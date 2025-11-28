<script>
    const scrollBtn = document.querySelector('.scroll-top');

    window.addEventListener('scroll', () => 
        {
            if (window.scrollY > 100) 
            { 
                scrollBtn.style.display = 'block';
            } 
            else 
            {
                scrollBtn.style.display = 'none';
            }
        }
    );

    document.getElementById("menu-toggle").addEventListener("click", function() 
        {
            const nav = document.getElementById("nav-list");
            nav.classList.toggle("active");

            const icon = this.querySelector("i");
            icon.classList.toggle("fa-bars");
            icon.classList.toggle("fa-xmark");
        }
    );

    const icon = document.getElementById("themeToggle").querySelector("i");

    if (isDarkMode) {
        icon.classList.replace("fa-moon", "fa-sun");
    } else {
        icon.classList.replace("fa-sun", "fa-moon");
    }

</script>

</body>
</html>