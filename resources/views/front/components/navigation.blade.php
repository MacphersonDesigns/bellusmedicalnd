<nav class="navbar navbar-expand-lg p-0">
    <a href="{{ route('front.index') }}" class="nav_logo d-none">
        <img src="{{ asset('front/images/logo.webp') }}" alt="image" class="img-fluid">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse"
        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="fa fa-bars"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto header-main__nav">
            <li class="nav-item active">
                <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.blade.php') ? 'active' : '' ?>"
                    href="{{ route('front.index') }}">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == '#') ? 'active' : '' ?>"
                    href="{{ route('front.about') }}">About Us</a>
            </li>

        <li class="nav-item drop-down">
            <a class="nav-link" href="javascript:void(0)">Services</a>
            <ul>
                @foreach ($wellnessServices as $parent)
                    <li @if($parent->services()->isNotEmpty()) class="drop-down" @endif>
                        <a href="{{ route('front.services.show', $parent->id) }}">
                            <span>{{ $parent->title }}</span>
                        </a>
                        @if($parent->services()->isNotEmpty())
                            <ul>
                                @foreach ($parent->services() as $child)
                                    <li>
                                        <a href="{{ route('service.show', $child->slug) }}">
                                            <span>{{ $child->name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </li>            <li class="nav-item">
                <a class="nav-link" href="https://www.nutrametrix.com/" target="_blank">Supplements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == '#') ? 'active' : '' ?>"
                    href="{{ route('front.blogs') }}">Blogs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == '#') ? 'active' : '' ?>"
                    href="https://www.google.com/search?sca_esv=921846c6c5ac185b&sxsrf=AE3TifNMl43WRf7zi7x8HixQ5VTYNL08bA:1756411739719&si=AMgyJEtREmoPL4P1I5IDCfuA8gybfVI2d5Uj7QMwYCZHKDZ-ExL5I3viGVEU_B4sl9hBtGBOsxUs9zazXCTvr-FlRDJC93iOGwoLbaBa4uG-s8uz5Katmk_h7Z3OQ3C67p91TD_6ZT3A4PzjDyb67z-rF-dTKXAYxS_VfAF6OoBOkOuhvXD6Ty1ybl2_6ge0_1ldPKqDMady&q=Bellus+Medical+Aesthetics+and+Integrative+Wellness+Reviews&sa=X&ved=2ahUKEwj19MzOp66PAxW4wjgGHejLK8YQ0bkNegQIHhAE&biw=1852&bih=927&dpr=1"
                    target="_blank">Reviews</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (basename($_SERVER['PHP_SELF']) == '#') ? 'active' : '' ?>"
                    href="{{ route('front.contact') }}">Contact Us</a>
            </li>
        </ul>
    </div>
</nav>
