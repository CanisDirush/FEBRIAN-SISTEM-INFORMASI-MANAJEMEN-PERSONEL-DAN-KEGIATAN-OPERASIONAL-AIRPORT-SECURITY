 <!-- FOOTER 5 -->

    <!-- Modal -->
    
    <section id="section-footer" class="mt-5 bg-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-3">
                    <img src="<?php echo base_url();?>assets/logo.png" width="72" height="72"
                        class="me-4" alt="">
                </div>
                <div class="col-12 col-md-5 mt-4 mt-md-0">
                    <h5 class="fw-bold text-uppercase"> SEKRETARIAT DAERAH KABUPATEN KAPUAS</h5>
                    <p class="w-75">
                        <i class="fa-solid fa-location-dot"></i>
                        Jalan Pemuda Km. 5,5 No. 1 Telp. (0513) – 21005 KODE POS 73515
                    </p>
                </div>
             <!--    <div class="col-12 col-md-4">
                    <h6 class="fw-bold text-dark">KONTAK KAMI</h6>
                    <ul>
                        <li class="mb-2">
                            <i class="fas fa-phone fa-fw"></i> 0813-9578-5665
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-envelope fa-fw"></i> polresmurungraya.kalteng@gmail.com
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-earth-africa fa-fw"></i>
                           polresmurungraya.kalteng.polri.go.id/
                        </li>
                    </ul>
                    <h6 class="fw-bold text-dark mt-5">SOSIAL MEDIA</h6>
                    <div class="d-flex align-items-center mt-2">
                        <a href="#" target="_blank" class="me-3">
                            <i class="fa-brands fa-youtube fa-fw fa-lg text-dark"></i>
                        </a>
                        <a href="#" target="_blank"
                            class="me-3">
                            <i class="fa-brands fa-instagram fa-fw fa-lg text-dark"></i>
                        </a>
                        <a href="#" target="_blank" class="me-3">
                            <i class="fa-brands fa-facebook-f fa-fw fa-lg text-dark"></i>
                        </a>
                    </div>
                </div> -->
            </div>
        </div>
    </section>
    <!-- END FOOTER 5 -->

    <!-- JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-pprn3073KE6tl6bjs2QrFaJGz5/SUsLqktiwsUTF55Jfv3qYSDhgCecCxMW52nD2" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script type="text/javascript">
        var myModal = new bootstrap.Modal(document.getElementById('modelId'), {
            keyboard: false
        })
        var modalToggle = document.getElementById('modal') // relatedTarget


        function setCookie(cname, cvalue, exdays) {
            // const d = new Date();
            // d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            var minutes = 30;
            var now = new Date();
            now.setTime(now.getTime() + (minutes * 60 * 1000));
            // cookievalue = escape(document.myform.customer.value) + ";"

            let expires = "expires=" + now.toUTCString();
            document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        }


        function getCookie(cname) {
            let name = cname + "=";
            let decodedCookie = decodeURIComponent(document.cookie);
            let ca = decodedCookie.split(';');
            for (let i = 0; i < ca.length; i++) {
                let c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        }


        function checkCookie() {
            let user = getCookie("client");
            console.log(user);
            if (!user) {
                myModal.show(modalToggle);
                setCookie("client", "lorem", 1);
            }
        }

        checkCookie();
        // myModal.show(modalToggle);
    </script>
    <script>
        AOS.init();
    </script>
</body>

</html>
