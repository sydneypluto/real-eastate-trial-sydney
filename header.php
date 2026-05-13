<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-bg text-text font-sans antialiased' ); ?>>
<?php wp_body_open(); ?>

<!-- Top Banner -->
<div class="hidden lg:flex justify-center items-center bg-bg border-b border-border py-3 px-6 relative z-50 text-sm overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-bg via-primary/5 to-bg opacity-50"></div>
    <div class="absolute inset-0 opacity-10 bg-[url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiPjxkZWZzPjxwYXR0ZXJuIGlkPSJ3YXZlIiB4PSIwIiB5PSIwIiB3aWR0aD0iMTAwIiBoZWlnaHQ9IjIwIiBwYXR0ZXJuVW5pdHM9InVzZXJTcGFjZU9uVXNlIj48cGF0aCBkPSJNMCAxMCBRIDI1IDIwLCA1MCAxMCBUIDEwMCAxMCIgZmlsbD0ibm9uZSIgc3Ryb2tlPSIjZmZmIiBzdHJva2Utd2lkdGg9IjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjd2F2ZSkiLz48L3N2Zz4=')]"></div>
    
    <div class="flex items-center gap-2 relative z-10">
        <span class="text-primary">✨</span>
        <span class="text-white">Discover Your Dream Property with Estatein</span>
        <a href="#" class="text-white underline hover:text-primary transition">Learn More</a>
    </div>
    
    <button class="absolute right-6 w-6 h-6 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-white/10 transition z-10" aria-label="Close banner">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
    </button>
</div>

<!-- Main Header -->
<header class="border-b border-border bg-surface sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        
        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2">
            <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 0 A20 20 0 1 0 40 20 Q20 20 20 0 Z" fill="#703BF7"/>
            </svg>
            <span class="font-display text-xl font-semibold text-white">Estatein</span>
        </a>

        <!-- Navigation -->
        <nav class="hidden lg:block">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'flex items-center gap-2 text-sm font-medium text-white',
                'fallback_cb'    => function() {
                    echo '<ul class="flex items-center gap-2 text-sm font-medium text-white">';
                    echo '<li><a href="' . esc_url( home_url('/') ) . '" class="px-5 py-2.5 ' . (is_front_page() ? 'bg-card border border-border' : 'hover:bg-card hover:border-border border border-transparent') . ' rounded-lg transition text-white">Home</a></li>';
                    echo '<li><a href="' . esc_url( site_url('/about-us/') ) . '" class="px-5 py-2.5 ' . (is_page('about-us') ? 'bg-card border border-border' : 'hover:bg-card hover:border-border border border-transparent') . ' rounded-lg transition text-white">About Us</a></li>';
                    echo '<li><a href="' . esc_url( get_post_type_archive_link('property') ) . '" class="px-5 py-2.5 ' . (is_post_type_archive('property') ? 'bg-card border border-border' : 'hover:bg-card hover:border-border border border-transparent') . ' rounded-lg transition text-white">Properties</a></li>';
                    echo '<li><a href="#" class="px-5 py-2.5 hover:bg-card hover:border-border border border-transparent rounded-lg transition text-white">Services</a></li>';
                    echo '</ul>';
                }
            ) );
            ?>
        </nav>

        <!-- CTA Button -->
        <a href="#contact" class="hidden lg:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">
            Contact Us
        </a>

        <!-- Mobile Menu Toggle -->
        <button id="mobile-menu-toggle" class="lg:hidden text-white p-2" aria-label="Toggle menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
    </div>
</header>
