(function () {
    var app = document.getElementById("app");
    var toggle = document.getElementById("nav-toggle");
    if (!app || !toggle) {
        return;
    }

    var storageKey = "trackhours.sidebar";
    var narrow = window.matchMedia("(max-width: 720px)").matches;
    var stored = null;

    try {
        stored = localStorage.getItem(storageKey);
    } catch (error) {
        stored = null;
    }

    function collapsed() {
        return app.classList.contains("is-collapsed");
    }

    function sync() {
        var isCollapsed = collapsed();
        toggle.setAttribute("aria-expanded", isCollapsed ? "false" : "true");
        toggle.setAttribute("aria-label", isCollapsed ? "Expand menu" : "Collapse menu");
    }

    if (stored === "collapsed" || (stored === null && narrow)) {
        app.classList.add("is-collapsed");
    }

    sync();

    toggle.addEventListener("click", function () {
        app.classList.toggle("is-collapsed");
        sync();
        try {
            localStorage.setItem(storageKey, collapsed() ? "collapsed" : "open");
        } catch (error) {
            /* ignore private-mode storage failures */
        }
    });
})();
