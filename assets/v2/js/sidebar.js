document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebarMenu");
    const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(sidebar);

    document.querySelectorAll("#sidebarMenu .nav-link").forEach((link) => {
        link.addEventListener("click", function () {
            // Delay closing to allow navigation to happen smoothly
            setTimeout(() => {
                offcanvasInstance.hide();
            }, 100);
        });
    });
});
