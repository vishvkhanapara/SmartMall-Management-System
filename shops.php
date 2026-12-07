<?php include 'header.php'; ?>

<section class="page-banner">
    <div>
        <p>STORE DIRECTORY</p>
        <h1>Explore Our Shops</h1>
        <p>Find your favourite brands and stores.</p>
    </div>
</section>

<section class="shops-section">

    <div class="section-title">
        <p>SHOPPING</p>
        <h2>Our Stores</h2>
    </div>

    <div class="filter-buttons">
        <button onclick="filterShops('all')">All</button>
        <button onclick="filterShops('fashion')">Fashion</button>
        <button onclick="filterShops('electronics')">Electronics</button>
        <button onclick="filterShops('beauty')">Beauty</button>
    </div>

    <div class="store-grid">

        <div class="store-card shop-item fashion">
            <div class="store-image">FASHION</div>
            <div class="store-info">
                <span>FASHION</span>
                <h3>Urban Style</h3>
                <p>Ground Floor • Shop G-12</p>
                <a href="#">View Store →</a>
            </div>
        </div>

        <div class="store-card shop-item electronics">
            <div class="store-image">ELECTRONICS</div>
            <div class="store-info">
                <span>ELECTRONICS</span>
                <h3>Tech World</h3>
                <p>First Floor • Shop F-08</p>
                <a href="#">View Store →</a>
            </div>
        </div>

        <div class="store-card shop-item beauty">
            <div class="store-image">BEAUTY</div>
            <div class="store-info">
                <span>BEAUTY</span>
                <h3>Glow Beauty</h3>
                <p>First Floor • Shop F-15</p>
                <a href="#">View Store →</a>
            </div>
        </div>

        <div class="store-card shop-item fashion">
            <div class="store-image">FASHION</div>
            <div class="store-info">
                <span>FASHION</span>
                <h3>Fashion Hub</h3>
                <p>Ground Floor • Shop G-20</p>
                <a href="#">View Store →</a>
            </div>
        </div>

    </div>

</section>

<?php include 'footer.php'; ?>