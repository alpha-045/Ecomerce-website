<nav class="navbar navbar-expand-lg bg-body-tertiary ">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><img
                src="https://logos.textgiraffe.com/logos/logo-name/Youness-designstyle-pastel-m.png" width="125"
                alt=""></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse  justify-content-center" id="navbarNavAltMarkup">
            <div class="navbar-nav nav-tabs">
                <a class="nav-link active" aria-current="page" href="#carouselExampleAutoplaying">Home</a>
                <a class="nav-link" href="#about-us">About Us</a>
                <a class="nav-link" href="#all-pro">Products</a>
                <a class="nav-link " href="#contact">Contact Us</a>
            </div>
            <div class="ms-auto" style="font-size: 30px;margin-top:5px;background:#FFFCFC">
                <div class="container-fluid">
                    @auth
                        <div style="display: flex;gap:15px">
                            <i class="bi bi-person-circle" style="cursor: pointer"></i>
                            <form action="/logOut" method="post">
                                @csrf
                                <button type="submit" style="background:none;border:none;">
                                    <i class="bi bi-box-arrow-left"></i>
                                </button>
                            </form>

                        </div>

                    @endauth
                    <i class="fa-solid fa-heart"></i>
                    <i class="fa-solid fa-cart-shopping"></i>

                </div>
            </div>

        </div>
    </div>
</nav>
