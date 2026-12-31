{{-- The cookie question: shown once per browser, and only when there is something to ask about. --}}
@if ($meta->asks)
  <section class="consent" id="consent" aria-label="Cookies" hidden>
    <p>May we use cookies to see how people use this site? Nothing is tracked unless you accept. <a href="{{ route('page.show', 'privacy-policy') }}">Privacy policy</a></p>
    <div><button type="button" data-consent="granted">Accept</button><button type="button" data-consent="denied">Decline</button></div>
  </section>
  <script>
    (function () {
      var box = document.getElementById("consent");
      if (window.vlConsent) return;
      box.hidden = false;
      box.addEventListener("click", function (e) {
        var choice = e.target.getAttribute("data-consent");
        if (!choice) return;
        try { localStorage.setItem("vl-consent", choice); } catch (err) {}
        box.hidden = true;
        if (choice === "granted") vlTrackers();
      });
    })();
  </script>
@endif
{!! $meta->code('body_end') !!}
