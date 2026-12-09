    <!-- Footer Scripts -->
    <script src="assets/js/sim3d.js?v=<?= time() ?>"></script>
    <script src="assets/js/app.js?v=<?= time() ?>"></script>
    <script>
        window.addEventListener('load', () => {
            if (typeof app !== 'undefined' && app.init) {
                app.init();
            }
        });
    </script>
</body>
</html>
