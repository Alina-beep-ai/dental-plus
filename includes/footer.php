<?php
// footer.php
?>
</main>

<footer>
    <div class="container">
        <div class="footer-simple">
            <div class="footer-logo">Дентал<span>Плюс</span></div>
            <p>Современная стоматология</p>
            <div class="footer-links">
                <a href="index.php">Главная</a>
                <a href="index.php?page=services">Услуги</a>
                <a href="index.php?page=doctors">Врачи</a>
                <a href="index.php?page=booking">Запись</a>
            </div>
        </div>
        <div class="footer-bottom">
            © <?= date('Y') ?> Дентал Плюс. Все права защищены.
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const item = this.closest('.faq-item');
            item.classList.toggle('open');
        });
    });
});
</script>
</body>
</html>