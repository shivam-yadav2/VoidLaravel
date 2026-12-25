// The 3D market lane on the home page.
//
// Every shop is real geometry with its light already baked into two textures
// (day and night), so nothing here is lit in the browser: that is what lets it
// look rendered and still run on a phone. Models, textures and videos live in
// public/site; which shops appear, and in what order, comes from the database
// through the JSON the home page prints (see App\Support\Lane and config/lane.php).
import * as T from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { MeshoptDecoder } from 'three/addons/libs/meshopt_decoder.module.js';

// metres between two shops
const W = 6,
    small = Math.min(innerWidth, innerHeight) < 620,
    still = matchMedia('(prefers-reduced-motion:reduce)').matches;
const cl = (x, a = 0, b = 1) => Math.min(b, Math.max(a, x)),
    ss = (a, b, x) => {
        x = cl((x - a) / (b - a));
        return x * x * (3 - 2 * x);
    },
    mix = (a, b, t) => a + (b - a) * t,
    C = (h) => new T.Color().setStyle(h, T.LinearSRGBColorSpace);
export function lane(canvas, { shops: SHOPS, base, version, onStop, onOpen }) {
    const N = SHOPS.length,
        url = (path) => `${base}/${path}?v=${version}`;
    const R = new T.WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    R.outputColorSpace = T.LinearSRGBColorSpace;
    R.setPixelRatio(Math.min(devicePixelRatio, small ? 1.6 : 1.75));
    R.autoClear = true;
    const S = new T.Scene(),
        cam = new T.PerspectiveCamera(36, 1, 0.1, 200),
        TL = new T.TextureLoader(),
        white = new T.DataTexture(new Uint8Array([120, 110, 130, 255]), 1, 1);
    white.needsUpdate = true;
    const U = { night: { value: 0 }, tint: { value: new T.Color(1, 1, 1) }, time: { value: 0 } };
    const texture = async (path) => {
        const t = await TL.loadAsync(url(path));
        t.flipY = false;
        t.anisotropy = 8;
        t.colorSpace = T.NoColorSpace;
        return t;
    };
    const ROAD = `float hs(vec2 p){return fract(sin(dot(p,vec2(12.98,78.2)))*43758.5);}float ns(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(hs(i),hs(i+vec2(1,0)),f.x),mix(hs(i+vec2(0,1)),hs(i+vec2(1,1)),f.x),f.y);}`;
    const baked = (d, n, ground, mir, paint) =>
        new T.ShaderMaterial({
            uniforms: {
                ...U,
                d: { value: d },
                n: { value: n },
                paint: { value: paint || new T.Color(1, 1, 1) },
                pk: { value: paint ? 1 : 0 },
            },
            transparent: ground,
            side: mir ? T.DoubleSide : T.FrontSide,
            vertexShader:
                'varying vec2 u;varying vec3 w;void main(){u=uv;vec4 p=modelMatrix*vec4(position,1.);w=p.xyz;gl_Position=projectionMatrix*viewMatrix*p;}',
            fragmentShader:
                ROAD +
                `uniform sampler2D d,n;uniform float night,pk;uniform vec3 tint,paint;varying vec2 u;varying vec3 w;void main(){
   ${mir ? 'if(w.y>.02)discard;' : ''}
   vec3 a=texture2D(d,u).rgb*tint,b=texture2D(n,u).rgb;b=pow(b,vec3(.86))*1.06;vec3 c=mix(a,b,night);
   if(pk>.5){float hi=max(c.r,max(c.g,c.b)),lo=min(c.r,min(c.g,c.b)),s=(hi-lo)/max(hi,.01);vec3 o=texture2D(d,u).rgb;float so=(max(o.r,max(o.g,o.b))-min(o.r,min(o.g,o.b)))/max(max(o.r,max(o.g,o.b)),.01);c=mix(c*paint*1.12,c,smoothstep(.2,.34,so));}
   float al=1.;${ground ? 'if(w.z>2.2){float q=smoothstep(.38,.7,ns(w.xz*vec2(.55,.9))+.25*ns(w.xz*3.)-.1);al=1.-mix(.16,.72,night)*(.35+.65*q);}' : ''}
   ${mir ? 'c*=mix(.8,.95,night);' : ''}gl_FragColor=vec4(c,al);}`,
        });
    // sky, drawn as one far plane that follows the camera
    const sky = new T.Mesh(
        new T.PlaneGeometry(2, 2),
        new T.ShaderMaterial({
            depthTest: false,
            depthWrite: false,
            uniforms: {
                a: { value: new T.Color() },
                b: { value: new T.Color() },
                night: U.night,
                time: U.time,
                sun: { value: new T.Vector2() },
                asp: { value: 1 },
            },
            vertexShader: 'varying vec2 u;void main(){u=uv;gl_Position=vec4(position.xy,1.,1.);}',
            fragmentShader:
                ROAD +
                `uniform vec3 a,b;uniform float night,asp,time;uniform vec2 sun;varying vec2 u;void main(){vec3 c=mix(a,b,smoothstep(.45,1.,u.y));vec2 p=(u-sun)*vec2(asp,1.);float r=length(p);c+=mix(vec3(1.,.82,.5)*.35*exp(-r*5.),vec3(.4,.4,.8)*.25*exp(-r*7.),night);c=mix(c,mix(vec3(1.,.97,.86),vec3(.97,.95,1.),night),smoothstep(.043,.04,r));
   vec2 g=u*vec2(asp,1.)*46.;float s=hs(floor(g));vec2 f=fract(g)-.5;c+=night*step(.93,s)*smoothstep(.09,.0,length(f))*(.6+.4*sin(time*2.+s*90.));gl_FragColor=vec4(c,1.);}`,
        }),
    );
    sky.frustumCulled = false;
    sky.renderOrder = -10;
    S.add(sky);
    // skyline: old Lucknow rooftops, domes and minarets
    function skyline(seed, z, y, sc, k) {
        const c = document.createElement('canvas');
        c.width = 2048;
        c.height = 512;
        const g = c.getContext('2d');
        let r = seed;
        const rnd = () => (r = (r * 16807) % 2147483647) / 2147483647;
        g.fillStyle = '#fff';
        let x = 0;
        const lit = [];
        while (x < 2048) {
            const w = 60 + rnd() * 110,
                h = 110 + rnd() * 170,
                t = rnd();
            g.fillRect(x, 512 - h, w + 1, h);
            if (t < 0.28) {
                const m = x + w / 2,
                    q = w * 0.36;
                g.beginPath();
                g.moveTo(m - q, 512 - h);
                g.bezierCurveTo(
                    m - q * 1.45,
                    512 - h - q * 1.1,
                    m - q * 0.35,
                    512 - h - q * 1.35,
                    m,
                    512 - h - q * 2,
                );
                g.bezierCurveTo(
                    m + q * 0.35,
                    512 - h - q * 1.35,
                    m + q * 1.45,
                    512 - h - q * 1.1,
                    m + q,
                    512 - h,
                );
                g.fill();
                g.fillRect(m - 1.5, 512 - h - q * 2.5, 3, q);
            } else if (t < 0.42) {
                const m = x + w / 2;
                g.fillRect(m - 9, 512 - h - 90, 18, 92);
                g.beginPath();
                g.arc(m, 512 - h - 92, 14, Math.PI, 0);
                g.fill();
                g.fillRect(m - 14, 512 - h - 60, 28, 6);
            } else if (t < 0.7) {
                g.fillRect(x + w * 0.2, 512 - h - 26, w * 0.3, 28);
                g.fillRect(x + w * 0.7, 512 - h - 40, 3, 42);
            }
            for (let i = 0; i < w / 22; i++)
                for (let j = 0; j < h / 34; j++)
                    if (rnd() < 0.42) lit.push([x + 8 + i * 22, 512 - h + 14 + j * 34]);
            x += w;
        }
        g.fillStyle = '#f00';
        g.globalCompositeOperation = 'source-atop';
        lit.forEach(([a, b]) => g.fillRect(a, b, 8, 12));
        const t = new T.CanvasTexture(c);
        t.wrapS = T.RepeatWrapping;
        t.repeat.x = 3;
        t.colorSpace = T.NoColorSpace;
        const m = new T.Mesh(
            new T.PlaneGeometry(240, 20 * sc),
            new T.ShaderMaterial({
                transparent: true,
                depthWrite: false,
                uniforms: { t: { value: t }, c: { value: new T.Color() }, night: U.night },
                vertexShader:
                    'varying vec2 u;void main(){u=uv*vec2(3.,1.);gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}',
                fragmentShader:
                    'uniform sampler2D t;uniform vec3 c;uniform float night;varying vec2 u;void main(){vec4 q=texture2D(t,vec2(fract(u.x),u.y));if(q.a<.1)discard;float w=q.r-q.g;gl_FragColor=vec4(mix(c,mix(c*.88,vec3(1.,.78,.42),night),w*.85),q.a);}',
            }),
        );
        m.position.set((W * N) / 2, y, z);
        m.renderOrder = -9 + k;
        S.add(m);
        return m;
    }
    const far = skyline(77, -46, 14, 1.5, 0),
        mid = skyline(1234, -22, 8.2, 1, 1);
    // shutters, painted by hand the way every bazaar does it
    function shutter(c, s) {
        const g = c.getContext('2d'),
            w = c.width,
            h = c.height;
        g.globalCompositeOperation = 'source-over';
        g.fillStyle = s.sh[0];
        g.fillRect(0, 0, w, h);
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        g.fillStyle = s.sh[1];
        const L = s.paint,
            big = L.length < 3;
        let y = big ? h * 0.4 : h * 0.17;
        L.forEach((t, i) => {
            let f = big ? (i ? h * 0.12 : h * 0.32) : h * 0.155;
            g.font = `${f}px Bungee, Impact, sans-serif`;
            const m = g.measureText(t).width;
            if (m > w * 0.86) {
                f *= (w * 0.86) / m;
                g.font = `${f}px Bungee, Impact, sans-serif`;
            }
            g.fillText(t, w / 2, y);
            y += big ? h * 0.29 : h * 0.21;
        });
        g.strokeStyle = s.sh[1];
        g.lineWidth = h * 0.014;
        g.strokeRect(w * 0.035, h * 0.055, w * 0.93, h * 0.86);
        g.globalAlpha = 0.16;
        for (let i = 0; i < 220; i++) {
            g.fillStyle = i % 2 ? '#fff' : '#000';
            g.fillRect((i * 197.3) % w, (i * 131.7) % h, 2 + ((i * 7) % 40), 1 + (i % 3));
        }
        g.globalAlpha = 1;
        for (let i = 0; i < 30; i++) {
            const a = (h * i) / 30,
                q = g.createLinearGradient(0, a, 0, a + h / 30);
            q.addColorStop(0, 'rgba(255,255,255,.26)');
            q.addColorStop(0.35, 'rgba(255,255,255,.04)');
            q.addColorStop(0.8, 'rgba(0,0,0,.26)');
            q.addColorStop(1, 'rgba(0,0,0,.5)');
            g.fillStyle = q;
            g.fillRect(0, a, w, h / 30 + 1);
        }
        g.fillStyle = 'rgba(20,20,32,.85)';
        g.fillRect(0, h * 0.965, w, h * 0.035);
        g.fillRect(w / 2 - 46, h * 0.93, 92, 14);
        const v = g.createLinearGradient(0, 0, 0, h * 0.2);
        v.addColorStop(0, 'rgba(0,0,0,.45)');
        v.addColorStop(1, 'rgba(0,0,0,0)');
        g.fillStyle = v;
        g.fillRect(0, 0, w, h * 0.2);
    }
    const shops = [],
        gl = new GLTFLoader().setMeshoptDecoder(MeshoptDecoder),
        OW = 4.5,
        OH = 2.8125,
        VS =
            'varying vec2 u;varying float y;void main(){u=uv;vec4 p=modelMatrix*vec4(position,1.);y=p.y;gl_Position=projectionMatrix*viewMatrix*p;}';
    const plane = new T.PlaneGeometry(OW, OH);
    SHOPS.forEach((s, i) => {
        const g = new T.Group();
        g.position.x = i * W;
        S.add(g);
        const o = { s, g, open: 0, want: 0, loaded: false, x: i * W };
        shops.push(o);
        o.sc = document.createElement('canvas');
        o.sc.width = small ? 512 : 1024;
        o.sc.height = small ? 320 : 640;
        o.st = new T.CanvasTexture(o.sc);
        o.st.colorSpace = T.NoColorSpace;
        o.st.anisotropy = 8;
        o.sm = new T.ShaderMaterial({
            uniforms: { t: { value: o.st }, o: { value: 0 }, ...U },
            vertexShader: VS,
            fragmentShader:
                'uniform sampler2D t;uniform float o,night;uniform vec3 tint;varying vec2 u;varying float y;void main(){if(u.y<o)discard;vec3 c=texture2D(t,vec2(u.x,u.y-o)).rgb;gl_FragColor=vec4(c*mix(tint*.92,vec3(.62,.55,.78),night)*(1.-.35*smoothstep(.8,1.,u.y)),1.);}',
        });
        const bg = document.createElement('canvas');
        bg.width = 960;
        bg.height = 600;
        o.ic = bg;
        o.it = new T.CanvasTexture(bg);
        o.it.colorSpace = T.NoColorSpace;
        {
            const c = bg.getContext('2d');
            c.fillStyle = '#15163a';
            c.fillRect(0, 0, 960, 600);
        }
        o.vm = new T.ShaderMaterial({
            uniforms: { t: { value: o.it }, o: { value: 0 }, night: U.night },
            vertexShader: VS,
            fragmentShader:
                'uniform sampler2D t;uniform float o,night;varying vec2 u;varying float y;void main(){if(u.y>o+.02)discard;vec3 c=texture2D(t,u).rgb;float e=smoothstep(0.,.012,min(min(u.x,1.-u.x),min(u.y,1.-u.y)));gl_FragColor=vec4(c*mix(.45,1.,e)*mix(.97,1.05,night),1.);}',
        });
        const at = (m, z) => {
            for (const f of [1, -1]) {
                const q = new T.Mesh(plane, m.clone());
                q.material.uniforms = m.uniforms;
                q.material.side = T.DoubleSide;
                q.position.set(0, f * (0.55 + OH / 2), z);
                q.scale.y = f;
                if (f < 0) {
                    q.renderOrder = -2;
                    (o.mir || (o.mir = [])).push(q);
                } else q.renderOrder = 2;
                g.add(q);
            }
        };
        at(o.vm, -0.32);
        at(o.sm, -0.12);
    });
    // Models are meshopt-compressed GLBs, gzipped once more. They are unpacked
    // here so the size doesn't depend on how the web server is configured.
    const model = async (id) => {
        const res = await fetch(url(`shops/${id}.bin`));
        if (!res.ok) throw new Error(`Shop model ${id}: ${res.status}`);
        const raw = await new Response(
            res.body.pipeThrough(new DecompressionStream('gzip')),
        ).arrayBuffer();
        return gl.parseAsync(raw, '');
    };
    async function load(o) {
        if (o.loaded) return;
        o.loaded = true;
        const id = o.s.shop;
        if (id === 'empty') o.paint = new T.Color(1, 1, 1);
        if (o.s.poster) {
            const im = new Image();
            im.onload = () => {
                o.ic.getContext('2d').drawImage(im, 0, 0, 960, 600);
                o.it.needsUpdate = true;
            };
            im.src = o.s.poster;
        }
        try {
            // Small textures first; big screens get the sharp ones afterwards.
            const [f, day, groundDay] = await Promise.all([
                model(id),
                texture(`shops/${id}_day_s.webp`),
                texture(`shops/${id}_gday.webp`),
            ]);
            o.mats = [];
            f.scene.updateMatrixWorld(true);
            f.scene.traverse((m) => {
                if (!m.isMesh) return;
                if (m.name.startsWith('ground')) {
                    m.material = o.ground = baked(groundDay, white, true);
                    m.renderOrder = 0;
                    return;
                }
                m.material = baked(day, white, false, false, o.paint);
                m.renderOrder = 1;
                // the same shop upside down, for the wet road
                const q = new T.Mesh(m.geometry, baked(day, white, false, true, o.paint));
                q.matrixAutoUpdate = false;
                q.matrix.makeScale(1, -1, 1).multiply(m.matrixWorld);
                q.renderOrder = -3;
                o.g.add(q);
                o.mats.push(m.material, q.material);
            });
            o.g.add(f.scene);
            o.ready = true;
            if (!small) sharpen(o, 'day', 'd');
        } catch (e) {
            console.warn(e);
            o.bad = true;
        }
        progress();
    }
    const swap = (o, slot, t) =>
        o.mats.forEach((m) => {
            const old = m.uniforms[slot].value;
            m.uniforms[slot].value = t;
            if (old !== white && old !== t) old.dispose();
        });
    const idle = self.requestIdleCallback || ((f) => setTimeout(f, 300));
    function sharpen(o, time, slot) {
        idle(async () => {
            try {
                swap(o, slot, await texture(`shops/${o.s.shop}_${time}.webp`));
            } catch {
                /* the small texture stays */
            }
        });
    }
    // Night light is only fetched once the lane is heading for the evening.
    async function loadNight(o) {
        if (!o.ready || o.night) return;
        o.night = 'loading';
        try {
            const [night, ground] = await Promise.all([
                texture(`shops/${o.s.shop}_night_s.webp`),
                texture(`shops/${o.s.shop}_gnight.webp`),
            ]);
            swap(o, 'n', night);
            if (o.ground) o.ground.uniforms.n.value = ground;
            if (!small) sharpen(o, 'night', 'n');
        } catch (e) {
            console.warn(e);
        }
        o.night = 'ready';
    }
    let onP;
    const progress = () => onP && onP(shops.filter((o) => o.ready || o.bad).length);
    function video(o, on) {
        if (!o.s.video) return;
        if (on && !o.v) {
            const v = (o.v = document.createElement('video'));
            v.muted = true;
            v.loop = true;
            v.playsInline = true;
            v.src = small ? o.s.videoSmall : o.s.video;
            v.addEventListener(
                'playing',
                () => {
                    const t = new T.VideoTexture(v);
                    t.colorSpace = T.NoColorSpace;
                    const go = () => {
                        o.vm.uniforms.t.value = t;
                    };
                    v.requestVideoFrameCallback
                        ? v.requestVideoFrameCallback(() => setTimeout(go, 60))
                        : setTimeout(go, 400);
                },
                { once: true },
            );
        }
        if (o.v) {
            if (on && o.v.paused) o.v.play().catch(() => {});
            else if (!on && !o.v.paused) o.v.pause();
        }
    }
    // the wall before the first shop, and the one after the last
    function wall(x, w, h, col, dep = 0.2) {
        const c = document.createElement('canvas');
        c.width = 256;
        c.height = 256;
        const g = c.getContext('2d');
        g.fillStyle = '#fff';
        g.fillRect(0, 0, 256, 256);
        for (let i = 0; i < 260; i++) {
            g.fillStyle = `rgba(${i % 2 ? '255,255,255' : '20,20,60'},${0.02 + 0.05 * (((i * 37) % 10) / 10)})`;
            const a = (i * 71) % 256,
                b = (i * 137) % 256;
            g.fillRect(a, b, 3 + ((i * 13) % 30), 20 + ((i * 29) % 90));
        }
        const t = new T.CanvasTexture(c);
        t.colorSpace = T.NoColorSpace;
        t.wrapS = t.wrapT = T.RepeatWrapping;
        const m = new T.ShaderMaterial({
            uniforms: { ...U, t: { value: t }, c: { value: C(col) } },
            vertexShader:
                'varying vec3 w;void main(){vec4 p=modelMatrix*vec4(position,1.);w=p.xyz;gl_Position=projectionMatrix*viewMatrix*p;}',
            fragmentShader:
                'uniform sampler2D t;uniform vec3 c,tint;uniform float night;varying vec3 w;void main(){vec3 k=c*(.72+.28*texture2D(t,w.xy*vec2(.13,.05)).rgb);k*=1.-.35*smoothstep(1.6,0.,abs(w.y));vec3 n=k*vec3(.42,.38,.72);gl_FragColor=vec4(mix(k*tint,n,night),1.);}',
            side: T.DoubleSide,
        });
        for (const f of [1, -1]) {
            const q = new T.Mesh(new T.PlaneGeometry(w, h), m);
            q.position.set(x, (f * h) / 2, 0.0);
            q.scale.y = f;
            q.renderOrder = f < 0 ? -3 : 1;
            S.add(q);
        }
        const cm = m.clone();
        cm.uniforms = { ...U, t: { value: t }, c: { value: C('#f4f1ff') } };
        const q = new T.Mesh(new T.BoxGeometry(w, 0.18, 0.5), cm);
        q.position.set(x, h, 0.1);
        q.renderOrder = 1;
        S.add(q);
    }
    wall(-3 - 12, 24, 7.1, '#2a45d6');
    wall(N * W - 3 + 12, 24, 7.1, '#e4dee0');
    const gm = new T.ShaderMaterial({
        uniforms: U,
        vertexShader:
            'varying vec3 w;void main(){vec4 p=modelMatrix*vec4(position,1.);w=p.xyz;gl_Position=projectionMatrix*viewMatrix*p;}',
        fragmentShader:
            ROAD +
            'uniform float night;uniform vec3 tint;varying vec3 w;void main(){float r=step(2.1,w.z);vec3 c=mix(vec3(.72,.66,.70),vec3(.62,.57,.64),r)*(.86+.2*ns(w.xz*vec2(1.3,2.))+.08*ns(w.xz*14.));vec2 g=fract(vec2(w.x/.95+.5*step(1.,mod(w.z/.6,2.)),w.z/.6));if(r<.5)c*=mix(.72,1.,step(.02,g.x)*step(.03,g.y));if(abs(w.z-2.1)<.08)c=mod(floor(w.x+.0),2.)<1.?vec3(.93):vec3(.14,.16,.2);gl_FragColor=vec4(mix(c*tint,c*vec3(.3,.26,.52),night),1.-.45*night*r);}',
        transparent: true,
    });
    for (const [x, w] of [
        [-15, 24],
        [N * W + 9, 24],
    ]) {
        const q = new T.Mesh(new T.PlaneGeometry(w, 30), gm);
        q.rotation.x = -Math.PI / 2;
        q.position.set(x, 0, 15 - 0.3);
        S.add(q);
    }
    {
        const q = new T.Mesh(new T.PlaneGeometry(W * N, 30), gm);
        q.rotation.x = -Math.PI / 2;
        q.position.set((W * (N - 1)) / 2, -0.004, 15 + 8.98);
        S.add(q);
    }
    // strings of bulbs over the lane
    {
        const P = [],
            L = [];
        for (let i = -1; i < N + 1; i++) {
            const a = i * W - 3,
                k = 16;
            for (let j = 0; j <= k; j++) {
                const t = j / k,
                    y = 6.55 - 1.15 * 4 * t * (1 - t) * 0.5,
                    x = a + W * t,
                    z = 1.9;
                P.push(x, y, z);
                if (j) {
                    const q = (j - 1) / k;
                    L.push(a + W * q, 6.55 - 1.15 * 2 * q * (1 - q), z, x, y, z);
                }
            }
        }
        const l = new T.LineSegments(
            new T.BufferGeometry().setAttribute('position', new T.Float32BufferAttribute(L, 3)),
            new T.LineBasicMaterial({ color: C('#1a1c33') }),
        );
        l.renderOrder = 3;
        S.add(l);
        const p = new T.Points(
            new T.BufferGeometry().setAttribute('position', new T.Float32BufferAttribute(P, 3)),
            new T.ShaderMaterial({
                transparent: true,
                depthWrite: false,
                uniforms: { ...U, px: { value: 1 } },
                vertexShader:
                    'uniform float px,time;varying float f;void main(){vec4 q=modelViewMatrix*vec4(position,1.);f=.8+.2*sin(time*1.7+position.x*9.);gl_PointSize=px*.62/-q.z;gl_Position=projectionMatrix*q;}',
                fragmentShader:
                    'uniform float night;varying float f;void main(){float r=length(gl_PointCoord-.5)*2.;float core=smoothstep(.24,.18,r);float a=core+night*f*.55*pow(max(0.,1.-r),2.2);vec3 c=mix(vec3(1.,.96,.86),mix(vec3(1.,.72,.3),vec3(1.,.95,.8),core),night);gl_FragColor=vec4(c,a);}',
            }),
        );
        p.renderOrder = 4;
        p.frustumCulled = false;
        S.add(p);
        S.bulbs = p;
    }
    // kites. The big one is yours.
    const kites = [];
    function kite(c1, c2, s) {
        const g = new T.Group(),
            v = (a, b, c) => {
                const m = new T.Mesh(
                    new T.BufferGeometry().setAttribute('position', new T.Float32BufferAttribute(a, 3)),
                    new T.MeshBasicMaterial({ color: C(b), side: T.DoubleSide }),
                );
                m.renderOrder = 5;
                g.add(m);
            };
        v([0, 1, 0, -1, 0.1, 0, 0, 0.1, 0.12, 0, 1, 0, 0, 0.1, 0.12, 1, 0.1, 0], c1);
        v([-1, 0.1, 0, 0, -1, 0, 0, 0.1, 0.12, 1, 0.1, 0, 0, 0.1, 0.12, 0, -1, 0], c2);
        v([0, -0.8, 0.02, -0.28, -1.25, 0, 0.28, -1.25, 0], c1);
        g.scale.setScalar(s);
        S.add(g);
        return g;
    }
    const mine = kite('#ffc21a', '#ff5a36', 0.5);
    [
        ['#e0206f', '#fff', 0.24],
        ['#fff', '#2f4bd8', 0.2],
        ['#35c2b0', '#ffc21a', 0.22],
        ['#ff5a36', '#5b0f2e', 0.18],
        ['#ffc21a', '#e0206f', 0.2],
    ].forEach((k, i) => kites.push({ g: kite(...k), i }));
    const SN = 40,
        sg = new T.BufferGeometry().setAttribute(
            'position',
            new T.Float32BufferAttribute(new Float32Array(SN * 3), 3),
        ),
        str = new T.Line(
            sg,
            new T.LineBasicMaterial({ color: C('#ffffff'), transparent: true, opacity: 0.75 }),
        );
    str.frustumCulled = false;
    str.renderOrder = 5;
    S.add(str);
    // live sign on the empty shop
    const LS = document.createElement('canvas');
    LS.width = 1024;
    LS.height = 190;
    const lt = new T.CanvasTexture(LS);
    lt.colorSpace = T.NoColorSpace;
    lt.anisotropy = 8;
    const E = shops[N - 1];
    {
        const m = new T.ShaderMaterial({
            uniforms: { t: { value: lt }, ...U },
            vertexShader: VS,
            fragmentShader:
                'uniform sampler2D t;uniform float night;uniform vec3 tint;varying vec2 u;varying float y;void main(){vec3 c=texture2D(t,u).rgb;float l=0.;for(int i=0;i<3;i++)l+=exp(-pow((u.x-(.14+.36*float(i)))*5.,2.))*(.45+.55*u.y);gl_FragColor=vec4(c*mix(tint*.95,vec3(.5,.42,.5)+l*vec3(.62,.5,.36),night),1.);}',
        });
        const q = new T.Mesh(new T.PlaneGeometry(5.33, 0.99), m);
        q.position.set(0, 4.11, 0.29);
        q.renderOrder = 2;
        E.g.add(q);
    }
    function sign(name, paint, trade, idea) {
        const g = LS.getContext('2d');
        g.fillStyle = '#fffdf8';
        g.fillRect(0, 0, 1024, 190);
        let f = 118;
        g.font = `${f}px Bungee, Impact, sans-serif`;
        const t = name || 'YOUR SHOP HERE',
            m = g.measureText(t).width;
        if (m > 950) {
            f *= 950 / m;
            g.font = `${f}px Bungee, Impact, sans-serif`;
        }
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        g.fillStyle = 'rgba(20,20,60,.22)';
        g.fillText(t, 519, 106);
        g.fillStyle = paint === '#ffffff' ? '#2f4bd8' : paint;
        g.fillText(t, 512, 99);
        lt.needsUpdate = true;
        if (E.paint) E.paint.set(C(paint === '#ffffff' ? '#ffffff' : paint)).lerp(new T.Color(1, 1, 1), 0.12);
        else E.want0 = paint;
        const c = E.ic.getContext('2d');
        c.fillStyle = paint === '#ffffff' ? '#2f4bd8' : paint;
        c.fillRect(0, 0, 960, 600);
        c.fillStyle = 'rgba(255,255,255,.95)';
        c.fillRect(0, 0, 960, 54);
        ['#ff5a36', '#ffc21a', '#35c2b0'].forEach((k, i) => {
            c.fillStyle = k;
            c.beginPath();
            c.arc(34 + i * 30, 27, 9, 0, 7);
            c.fill();
        });
        c.fillStyle = '#fff';
        c.textAlign = 'left';
        c.textBaseline = 'alphabetic';
        c.font = '800 64px "Anek Latin", sans-serif';
        let y = 190,
            l = '';
        for (const w of idea.split(' ')) {
            if (c.measureText(l + w).width > 840) {
                c.fillText(l, 60, y);
                y += 74;
                l = '';
            }
            l += w + ' ';
        }
        c.fillText(l, 60, y);
        c.font = '600 30px "Anek Latin", sans-serif';
        c.fillText(trade, 60, 530);
        E.it.needsUpdate = true;
    }
    const redraw = () =>
        shops.forEach((o) => {
            shutter(o.sc, o.s);
            o.st.needsUpdate = true;
        });
    redraw();
    Promise.all(['40px Bungee', '800 40px "Anek Latin"'].map((f) => document.fonts.load(f))).then(() => {
        redraw();
        api.onfont && api.onfont();
    });
    const KEY = [
        [0, '#ffd9b0', '#8db8ff', [1.04, 0.94, 0.86], 0.24],
        [0.2, '#dcefff', '#6fb2ff', [1.02, 1, 0.97], 0.42],
        [0.45, '#d2ecff', '#4c9cf5', [1, 1, 1], 0.6],
        [0.62, '#ffc58a', '#7f8df0', [1.06, 0.9, 0.76], 0.72],
        [0.76, '#ff8f6b', '#5a43c4', [1.02, 0.74, 0.66], 0.55],
        [0.88, '#5b3fae', '#1c1663', [0.8, 0.6, 0.8], 0.8],
        [1, '#3f339c', '#110e40', [0.7, 0.55, 0.8], 0.8],
    ];
    let pos = 0,
        cur = 0,
        vx = 0,
        over = -1,
        force = null,
        nk = 0,
        px = 0.585,
        py = 0.14,
        kx = -3,
        ky = 7,
        W0 = 1,
        H0 = 1,
        run = true,
        last = 0,
        stop = -1,
        held = -9,
        spin = 0,
        now = 0;
    const api = {
        set: (v) => {
            pos = v;
        },
        sign,
        force: (v) => {
            force = v;
            return force;
        },
        /** Is it evening, or on its way? (The light itself fades in.) */
        dark: false,
        onprogress: (f) => {
            onP = f;
            progress();
        },
        run: (v) => {
            if (v && !run) {
                run = true;
                last = 0;
                requestAnimationFrame(loop);
            } else if (!v) {
                run = false;
                shops.forEach((o) => video(o, false));
            }
        },
        // Set on an upright phone: heights in pixels of the title, and of the
        // panels under the first shop, the others and the empty one.
        phone: null,
        pace: 0,
        // the kite follows a finger, and loops when it is tapped
        fly: (x, y) => {
            const r = canvas.getBoundingClientRect();
            px = cl((x - r.left) / r.width);
            py = cl((y - r.top) / r.height, 0.06, 0.8);
            held = now;
        },
        tap: (x, y) => {
            const r = canvas.getBoundingClientRect(),
                k = api.proj(...mine.position.toArray());
            if (Math.hypot(x - r.left - k[0], y - r.top - k[1]) < 44) spin = 1;
            else {
                const i = pick({ clientX: x, clientY: y });
                held = now;
                if (i >= 0) onOpen(i, Math.abs(i - cur) < 0.4);
            }
        },
        resize,
        frame,
        proj: (x, y, z) => {
            const v = new T.Vector3(x, y, z).project(cam);
            return [((v.x + 1) / 2) * W0, ((1 - v.y) / 2) * H0];
        },
        shops,
        cam,
    };
    function resize() {
        W0 = canvas.clientWidth;
        H0 = canvas.clientHeight;
        if (!W0) return;
        R.setSize(W0, H0, false);
        cam.aspect = W0 / H0;
        cam.updateProjectionMatrix();
        sky.material.uniforms.asp.value = cam.aspect;
        S.bulbs.material.uniforms.px.value = H0 * R.getPixelRatio();
    }
    new ResizeObserver(resize).observe(canvas);
    resize();
    const ray = new T.Raycaster(),
        hitP = new T.Plane(new T.Vector3(0, 0, 1), 0),
        pick = (e) => {
            const r = canvas.getBoundingClientRect(),
                x = (e.clientX - r.left) / r.width,
                y = (e.clientY - r.top) / r.height;
            px = x;
            py = y;
            ray.setFromCamera(new T.Vector2(x * 2 - 1, 1 - y * 2), cam);
            const v = ray.ray.intersectPlane(hitP, new T.Vector3());
            if (!v || v.y < 0.1 || v.y > 8) return -1;
            const i = Math.round(v.x / W);
            return i < 0 || i >= N ? -1 : i;
        };
    addEventListener(
        'pointermove',
        (e) => {
            if (e.pointerType === 'touch') return;
            const i = e.target === canvas ? pick(e) : -1;
            if (e.target !== canvas) {
                const r = canvas.getBoundingClientRect();
                px = cl((e.clientX - r.left) / r.width);
                py = cl((e.clientY - r.top) / r.height);
            }
            over = i;
            canvas.style.cursor = i > 0 ? 'pointer' : '';
        },
        { passive: true },
    );
    canvas.addEventListener('click', (e) => {
        const i = pick(e);
        if (i >= 0) onOpen(i, Math.abs(i - cur) < 0.4);
    });
    /**
     * Upright phone: fit the shop into the space between the title and the panel
     * below it. Returns the height of the view in metres and its middle.
     */
    function frameShop(ph, hero, end) {
        const spot = (top, bottom, roof, wide) => {
            const free = Math.max(60, H0 - top - bottom),
                need = (roof + 0.35) / free,
                k = cl(need, wide / W0, 11 / W0), // metres in one pixel
                H = H0 * k;
            // On a short screen the roof stays and the panel covers the doorstep.
            return { H, y: need > k ? roof + top * k - H / 2 : H / 2 - 0.35 - bottom * k };
        };
        const a = spot(ph.title + 6, ph.hero, 8.7, 6.9),
            b = spot(0, ph.dock, 7.5, 6.5),
            c = spot(0, ph.own, 6.6, 6.3),
            v = (key) => mix(mix(b[key], c[key], end), a[key], hero);
        return { H: v('H'), y: v('y') };
    }
    function frame(t, dt) {
        const ph = api.phone,
            k = still ? 1 : 1 - Math.exp(-dt * (ph ? api.pace || 18 : 5.5)),
            from = cur;
        now = t;
        cur += (pos - cur) * k;
        const near = Math.round(cl(cur, 0, N - 1)),
            f = cur - Math.round(cur),
            mv = Math.sin(Math.PI * cl(Math.abs(cur - Math.round(cur)) * 1.0, 0, 0.5)) ** 2 * 2;
        const a = cam.aspect,
            tall = a < 0.95,
            hero = cl(1 - cur / 0.8),
            end = cl((cur - (N - 2)) / 1);
        let H = tall ? Math.max(mix(6.7, 7.8, hero) / a, 8.4) : 8.05 + 1.3 * Math.min(1, mv);
        if (!tall) H = Math.max(H, 9.4 / a + 0);
        if (!tall) H = mix(H, Math.max(8.5, 15.4 / a), hero * hero * (3 - 2 * hero));
        const fit = ph && frameShop(ph, ss(0, 1, hero), ss(0, 1, end));
        if (fit) H = fit.H;
        const D = H / 2 / Math.tan((18 * Math.PI) / 180);
        let x = cur * W;
        if (!tall) {
            x += mix(0, -4.35, ss(0, 1, hero));
            x += mix(0, -2.3 * Math.min(1, a / 1.6), ss(0, 1, end));
        }
        const yl = fit
            ? fit.y
            : tall
              ? H * 0.5 - mix(H * 0.305, 1.15, ss(0, 1, hero))
              : H * 0.5 - 1.12;
        if (ph) vx += (((cur - from) / Math.max(dt, 0.008)) * 0.22 - vx) * (1 - Math.exp(-dt * 7));
        else vx += ((pos - cur) * 1.1 - vx) * k;
        cam.position.set(x - cl(vx, -1.4, 1.4) * 1.2, mix(2.2, yl, 0.6), D);
        cam.lookAt(x + cl(vx, -1.4, 1.4) * 0.5, yl, 0);
        cam.updateMatrixWorld();
        // a phone sees one shop and its neighbours, a laptop up to five
        const reach = tall ? 1.6 : 2.6;
        const tm = cl(cur / (N - 1)),
            evening = force == null ? tm > 0.45 : force > 0 || nk > 0.01;
        let nw = force == null ? ss(0.62, 0.86, tm) : force;
        api.dark = nw > 0.5;
        if (evening) {
            const seen = shops.filter((o) => Math.abs(o.x - x) < W * reach);
            seen.forEach(loadNight);
            // hold the light until the shops in view have their night textures
            if (nw > nk && seen.some((o) => !o.bad && o.night !== 'ready')) nw = nk;
        }
        nk += (nw - nk) * (still ? 1 : 1 - Math.exp(-dt * 3));
        U.night.value = nk;
        U.time.value = t;
        let q = force == null ? tm : force ? 1 : 0.4;
        if (force != null) q = mix(0.4, 1, nk);
        let j = 1;
        while (j < KEY.length - 1 && q > KEY[j][0]) j++;
        const A = KEY[j - 1],
            B = KEY[j],
            e = cl((q - A[0]) / (B[0] - A[0])),
            u = sky.material.uniforms;
        u.a.value.copy(C(A[1])).lerp(C(B[1]), e);
        u.b.value.copy(C(A[2])).lerp(C(B[2]), e);
        U.tint.value.setRGB(...[0, 1, 2].map((i) => mix(A[3][i], B[3][i], e)));
        u.sun.value.set(tall ? 0.86 : 0.82, tall ? mix(0.9, 0.52, hero) : mix(A[4], B[4], e) + 0.28);
        mid.material.uniforms.c.value
            .copy(u.a.value)
            .lerp(u.b.value, 0.45)
            .multiplyScalar(mix(0.86, 0.62, nk));
        far.material.uniforms.c.value
            .copy(u.a.value)
            .lerp(u.b.value, 0.3)
            .multiplyScalar(mix(0.95, 0.85, nk));
        shops.forEach((o, i) => {
            const d = Math.abs(o.x - x),
                vis = d < W * 0.5 + H * a * 0.5 + 3;
            o.g.visible = vis;
            if (d < W * reach) load(o);
            if (Math.abs(i - cur) < (tall ? 0.55 : 0.62) && (i || cur > -1))
                o.want = i === 0 ? ss(0, 0.0001, cur - 0.06) || (t > 2.2 ? 1 : 0) : 1;
            const w = o.want || (i < cur ? 1 : 0);
            o.open += (w - o.open) * (still ? 1 : 1 - Math.exp(-dt * 2.6));
            o.sm.uniforms.o.value = o.open * 0.985;
            o.vm.uniforms.o.value = o.open;
            video(o, vis && o.open > 0.03 && d < W * (small ? 0.8 : 1.6));
        });
        if (E.want0 && E.paint) {
            E.paint.set(C(E.want0)).lerp(new T.Color(1, 1, 1), 0.12);
            E.want0 = null;
        }
        // kite: chases the pointer, but only through the upper part of the view
        if (ph && t - held > 2.4) {
            // left alone, it waits beside the title, or over the roof
            px = mix(0.14, 0.9, hero);
            py = mix(0.1, 0.16, hero);
        }
        const hw = (H * a) / 2,
            tx = x + (px - 0.5) * 2 * hw * (ph ? 0.84 : 0.92),
            ty =
                yl +
                (0.5 -
                    (ph
                        ? py
                        : tall
                          ? mix(Math.min(py, 0.3), 0.47, hero)
                          : Math.min(py, 0.42))) *
                    H *
                    (ph ? 0.86 : 0.92),
            z = 2.6,
            chase = 1 - Math.exp(-dt * (ph ? 5 : 2.1));
        kx += (tx - kx) * chase;
        ky += (ty - ky) * chase;
        mine.scale.setScalar(ph ? 0.4 : 0.5);
        spin = Math.max(0, spin - dt * 1.1);
        const dx = tx - kx;
        mine.position.set(kx + Math.sin(t * 0.9) * 0.18, ky + Math.sin(t * 1.4) * 0.12, z);
        mine.rotation.set(0.25, 0, cl(-dx * 0.22, -0.9, 0.9) + Math.sin(t * 1.1) * 0.13);
        if (spin) {
            const s = spin * spin * (3 - 2 * spin);
            mine.rotation.z += s * Math.PI * 4;
            mine.position.y += Math.sin(s * Math.PI) * 0.7;
        }
        const p = sg.attributes.position,
            ex = ph ? x + mix(-1.1, 1.1, ss(0.3, 0.7, hero)) * hw : x - hw * 1.02,
            ey = ph ? ky - H * 0.2 : yl - H * 0.2,
            ez = 4;
        for (let i = 0; i < SN; i++) {
            const s = i / (SN - 1);
            p.setXYZ(
                i,
                mix(mine.position.x, ex, s),
                mix(mine.position.y, ey, s) - Math.sin(s * Math.PI) * 0.9,
                mix(z, ez, s),
            );
        }
        p.needsUpdate = true;
        str.material.opacity = mix(0.8, 0.45, nk);
        kites.forEach(({ g, i }) => {
            g.position.set(
                x * 0.55 + (((i * 7.3) % 5) - 2) * 3.6 + Math.sin(t * 0.3 + i) * 0.8 + cur * W * 0.32,
                9.6 + (i % 3) * 1.5 + Math.sin(t * 0.6 + i * 2) * 0.4,
                -8,
            );
            g.rotation.z = Math.sin(t * 0.7 + i * 1.7) * 0.35;
        });
        if (near !== stop) {
            stop = near;
            onStop(near);
        }
        api.tick && api.tick(cur, x, H, tall);
        R.render(S, cam);
    }
    // Slow phone or laptop: draw fewer pixels rather than fewer frames.
    let slow = 0;
    function steady(dt) {
        slow = cl(slow + (dt > 0.03 ? 1 : -1), 0, 45);
        if (slow === 45 && R.getPixelRatio() > 1) {
            R.setPixelRatio(Math.max(1, R.getPixelRatio() * 0.75));
            slow = 0;
            resize();
        }
    }
    function loop(ms) {
        if (!run) return;
        requestAnimationFrame(loop);
        const dt = last ? Math.min(0.05, (ms - last) / 1000) : 0.016;
        last = ms;
        if (document.hidden) return;
        frame(ms / 1000, dt);
        steady(dt);
    }
    if (!self.HOLD) requestAnimationFrame(loop);
    return api;
}
