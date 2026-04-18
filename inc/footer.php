<?php
// Jika user login, tutup main + wrapper
if(isset($_SESSION['user_id'])):
?>
        </main>
    </div> <!-- end d-flex wrapper -->
<?php else: ?>

</div> <!-- end container for login -->

<?php endif; ?>

<!-- ================================
     JAVASCRIPT
================================ -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom Main JS -->
<script src="assets/js/main.js"></script>

</body>
</html>
