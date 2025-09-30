</body>
    <script src="	https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
         $('.table').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,        // prevent columns from being too small
            "scrollX": true            // enable horizontal scroll
        });
    });
    </script>

</html>