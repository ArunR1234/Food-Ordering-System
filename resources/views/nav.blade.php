<div class="logo"><i class="fa-solid fa-utensils"></i> R Menu</div>
<button class="nav-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
    <i class="fa-solid fa-bars"></i>
</button>
<ul>
    <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> HOME</a></li>
    <li><a href="/menu"><i class="fa-solid fa-book-open"></i> MENU</a></li>
    <li><a href="/cart"><i class="fa-solid fa-cart-shopping"></i> CART</a></li>
    <li><a href="/track-orders"><i class="fa-solid fa-truck"></i> TRACK</a></li>
    <li><a href="{{ route('about') }}"><i class="fa-solid fa-circle-info"></i> ABOUT</a></li>
    <li><a href="/contact"><i class="fa-solid fa-envelope"></i> CONTACT</a></li>
    <li><a href="/ourchefs"><i class="fa-solid fa-user"></i> CHEFS</a></li>




</ul>
<div class="icons">
    <a href="{{ route('logout') }}" class="logout-btn"> Logout</a>
</div>
