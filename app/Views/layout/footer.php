</main>
<footer>
    <p>&copy; <?= date('Y') ?> User Management System</p>
</footer>
</div>
<script>
    // Automatically hide flash messages after 4 seconds
    setTimeout(function () {
        const flashMessages = document.querySelectorAll('.flash-msg');
        flashMessages.forEach(el => {
            el.style.display = 'none';
        });
    }, 4000); // 4000ms = 4 seconds
</script>
</body>

</html>