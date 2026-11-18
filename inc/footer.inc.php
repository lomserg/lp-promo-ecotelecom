<footer class="footer">
    <div class="footer-main">
        <img src="./img/Group_81.svg" alt="" class="footer-logo" />
        <p class="footer-text fs-100">
            «Экотелеком» — провайдер в Москве и Московской области
        </p>
        <p class="footer-fineprint fs-100">
            Продолжая использовать наш сайт, вы даете согласие на обработку файлов
            Cookies и других пользовательских данных
        </p>
        <p class="footer-fineprint fs-100">© Экотелеком 2025</p>
    </div>
    <ul class="social-list">
        <li class="social-item">
            <a href="https://vk.com/ecotelecom_msk" class="social-link"><i class="fab fa-vk"></i></a>
        </li>
        <!--   <li class="social-item"><a href="https://www.facebook.com/ecotelecom" class="social-link"><i
                            class="fab fa-facebook-square"></i></a></li>
                <li class="social-item"><a href="https://www.instagram.com/ecotelecom_official/" class="social-link"><i
                            class="fab fa-instagram"></i></a></li>-->
    </ul>
</footer>






<script src="https://unpkg.com/@popperjs/core@2"></script>
<script src="https://unpkg.com/tippy.js@6"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const pageUrl = document.getElementById('page_url');

    if (pageUrl) {
        pageUrl.value = window.location.href;
    }

    const params = new URLSearchParams(window.location.search);

    const utmSource = document.getElementById('utm_source');
    const utmMedium = document.getElementById('utm_medium');
    const utmCampaign = document.getElementById('utm_campaign');
    const utmTerm = document.getElementById('utm_term');

    if (utmSource) {
        utmSource.value = params.get('utm_source') || '';
    }

    if (utmMedium) {
        utmMedium.value = params.get('utm_medium') || '';
    }

    if (utmCampaign) {
        utmCampaign.value = params.get('utm_campaign') || '';
    }

    if (utmTerm) {
        utmTerm.value = params.get('utm_term') || '';
    }
});
</script>
</body>

</html>