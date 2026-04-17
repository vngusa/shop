</main>
    <footer>
        <p align="center">Подвал сайта</p>
        <nav>
            <ul>
                <li><a href="index.php">Главная</a></li>
                <li><a href="catalog.php">Каталог</a></li>
                <li><a href="about.php">О нас</a></li>
                <li><a href="contacts.php">Контакты</a></li>
            </ul>
        </nav>
    </footer>
    <script>
        const btn = document.getElementById('buyBtn');
        if (btn) {
            btn.addEventListener('click', () => {
                alert('Поздравляем с покупкой!');
            });
        }
    </script>
</body>
</html>