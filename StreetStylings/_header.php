<?php $q = $_GET['q'] ?? ''; ?>
<header class="header">
    <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-6 py-5">
        <a class="brand" href="index.php">Street Stylings</a>
        <form class="search" action="index.php" method="get">
            <input name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search tees, e.g. 'graphic' or 'urban'" aria-label="Search t-shirts">
            <button type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
        </form>
        <nav class="nav flex gap-5">
            <a href="cart.php" class="nav-link"><i class="fas fa-shopping-cart mr-2"></i>Cart</a>
            <a href="checkout.php" class="nav-link"><i class="fas fa-credit-card mr-2"></i>Checkout</a>
        </nav>
    </div>
</header>
<style>
    .header { 
        background: linear-gradient(135deg, #1e3a8a 0%, #111827 70%); 
        position: sticky; 
        top: 0; 
        z-index: 30; 
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2); 
        font-family: 'Inter', sans-serif;
        padding: 0.5rem 0;
    }
    .brand { 
        font-size: 2.5rem; 
        font-weight: 900; 
        color: #ffffff; 
        text-decoration: none; 
        letter-spacing: -0.05em; 
        background: linear-gradient(to right, #ffffff, #facc15); 
        -webkit-background-clip: text; 
        -webkit-text-fill-color: transparent; 
        transition: transform 0.3s ease; 
    }
    .brand:hover { 
        transform: scale(1.03); 
    }
    .search { 
        display: flex; 
        align-items: center; 
        width: 100%; 
        max-width: 550px; 
        position: relative; 
        background: #ffffff; 
        border-radius: 9999px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: box-shadow 0.3s ease;
    }
    .search:hover { 
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25); 
    }
    .search input { 
        background: transparent; 
        border: none; 
        padding: 0.85rem 1.5rem; 
        width: 100%; 
        font-size: 1.1rem; 
        color: #1e3a8a; 
        font-weight: 500; 
    }
    .search input:focus { 
        outline: none; 
        box-shadow: inset 0 0 0 2px #f43f5e; 
    }
    .search input::placeholder { 
        color: #6b7280; 
        font-weight: 400; 
    }
    .search button { 
        background: #f43f5e; 
        color: #ffffff; 
        padding: 0.85rem 1.5rem; 
        border-radius: 9999px; 
        border: none; 
        transition: all 0.3s ease; 
    }
    .search button:hover { 
        background: #facc15; 
        transform: scale(1.1); 
    }
    .nav-link { 
        color: #ffffff; 
        font-weight: 600; 
        font-size: 1.1rem; 
        text-decoration: none; 
        padding: 0.6rem 1.5rem; 
        border-radius: 9999px; 
        background: rgba(255, 255, 255, 0.15); 
        transition: all 0.3s ease; 
        display: flex; 
        align-items: center; 
    }
    .nav-link:hover { 
        background: #f43f5e; 
        transform: translateY(-3px); 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25); 
    }
    @media (max-width: 640px) {
        .brand { font-size: 2rem; }
        .search { max-width: 100%; }
        .nav-link { font-size: 1rem; padding: 0.5rem 1.25rem; }
        .nav { gap: 3; }
    }
</style>