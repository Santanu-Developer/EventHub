<!-- JavaScript Files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/scripts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
<script src="assets/demo/chart-area-demo.js"></script>
<script src="assets/demo/chart-bar-demo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
<script src="js/datatables-simple-demo.js"></script>

<!-- Sidebar Search Logic -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("navbarSearchInput");
        const resultsBox = document.getElementById("sidebarSearchResults");
        const sidebarLinks = Array.from(document.querySelectorAll(".sb-sidenav-menu .nav-link"));

        searchInput.addEventListener("input", function () {
            const keyword = this.value.toLowerCase().trim();
            resultsBox.innerHTML = "";

            if (keyword.length === 0) {
                resultsBox.style.display = "none";
                return;
            }

            const matches = sidebarLinks.filter(link => link.textContent.toLowerCase().includes(keyword));

            if (matches.length > 0) {
                matches.forEach(link => {
                    const clone = link.cloneNode(true);
                    clone.classList.remove("collapsed"); // in case it's a collapsed menu
                    resultsBox.appendChild(clone);
                });
                resultsBox.style.display = "block";
            } else {
                resultsBox.innerHTML = '<div class="p-2 text-muted">No results found</div>';
                resultsBox.style.display = "block";
            }
        });

        // Hide search results when clicking outside
        document.addEventListener("click", function (e) {
            if (!searchInput.contains(e.target) && !resultsBox.contains(e.target)) {
                resultsBox.style.display = "none";
            }
        });
    });
</script>

</body>
</html>
