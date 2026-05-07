(function () {
    var nav = document.getElementById("primary-nav");
    var toggle = document.getElementById("navToggle");
    if (toggle && nav) {
        toggle.addEventListener("click", function () {
            var open = nav.classList.toggle("is-open");
            toggle.setAttribute("aria-expanded", open ? "true" : "false");
        });
    }

    var rateEl = document.getElementById("liveRate");
    if (rateEl) {
        var base = rateEl.getAttribute("data-base") || "USD";
        var quote = rateEl.getAttribute("data-quote") || "SOS";
        var path = document.querySelector('script[src*="app.js"]');
        var root = "";
        if (path && path.src) {
            root = path.src.replace(/\/assets\/js\/app\.js.*$/, "");
        }
        fetch(root + "/api_exchange.php", { credentials: "same-origin" })
            .then(function (r) {
                return r.json();
            })
            .then(function (j) {
                if (!j || !j.ok) return;
                var rate = Number(j.rate);
                if (!isFinite(rate)) return;
                rateEl.textContent =
                    "1 " + base + " ≈ " + rate.toLocaleString(undefined, { maximumFractionDigits: 2 }) + " " + quote;
                rateEl.setAttribute("title", "Source: " + (j.source || "n/a"));
            })
            .catch(function () {
                rateEl.textContent = "1 " + base + " ≈ 571 " + quote + " (offline)";
            });
    }
})();
