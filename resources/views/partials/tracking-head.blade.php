{{--
  Trackers, set up at Admin → SEO → Tracking and per page at Admin → SEO → Pages.

  Tag Manager, Analytics and the Meta Pixel load at once when "Ask visitors
  first" is off, otherwise after Accept (partials/tracking-body). An address
  with ?gtm_debug (Google's Tag Assistant) always loads them, so tags can be
  tested. IDs are format-checked in App\Support\Seo before they are printed.

  Pasted code is printed as it is: only a signed-in admin can set it.
--}}
@if ($meta->tracks())
  <script>
    window.dataLayer = window.dataLayer || [];
    window.vlTrackers = function () {
      if (window.vlTracking) return;
      window.vlTracking = true;
      var add = function (src) {
        var s = document.createElement("script");
        s.async = true; s.src = src; document.head.appendChild(s);
      };
      @if ($meta->ga)
        window.gtag = function () { window.dataLayer.push(arguments); };
        gtag("js", new Date());
        gtag("config", "{{ $meta->ga }}");
        add("https://www.googletagmanager.com/gtag/js?id={{ $meta->ga }}");
      @endif
      @if ($meta->gtm)
        window.dataLayer.push({ "gtm.start": Date.now(), event: "gtm.js" });
        @foreach ($meta->gtm as $container)
          add("https://www.googletagmanager.com/gtm.js?id={{ $container }}");
        @endforeach
      @endif
      @if ($meta->pixel)
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq("init", "{{ $meta->pixel }}");
        fbq("track", "PageView");
      @endif
    };
    @if ($meta->asks)
      try { window.vlConsent = localStorage.getItem("vl-consent"); } catch (e) {}
      if (window.vlConsent === "granted" || location.search.indexOf("gtm_debug") > -1) vlTrackers();
    @else
      vlTrackers();
    @endif
  </script>
@endif
{!! $meta->code('head') !!}
