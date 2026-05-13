<?php get_header(); ?>

<?php while ( have_posts() ) : the_post(); 
    $price    = get_post_meta( get_the_ID(), 'price', true );
    $beds     = get_post_meta( get_the_ID(), 'bedrooms', true );
    $baths    = get_post_meta( get_the_ID(), 'bathrooms', true );
    $area     = get_post_meta( get_the_ID(), 'area_sqm', true );
    $location = get_post_meta( get_the_ID(), 'location', true );
?>

<div class="max-w-7xl mx-auto px-6 py-12">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-white mb-2 flex flex-wrap items-center gap-4">
                <?php the_title(); ?>
                <?php if ($location): ?>
                    <span class="text-sm font-normal text-white border border-border bg-surface px-4 py-1.5 rounded-lg flex items-center gap-2">
                        📍 <?php echo esc_html($location); ?>
                    </span>
                <?php endif; ?>
            </h1>
        </div>
        <div class="text-left md:text-right">
            <p class="text-muted text-sm mb-1">Price</p>
            <p class="font-display text-3xl font-bold text-white"><?php echo esc_html( ret_format_price( $price ) ); ?></p>
        </div>
    </div>

    <!-- Gallery Section -->
    <div class="bg-surface border border-border p-6 md:p-10 rounded-2xl mb-12">
        <!-- Thumbnails row (Top) -->
        <div class="flex gap-4 overflow-x-auto mb-6 pb-2 scrollbar-hide">
            <?php for($i=1; $i<=9; $i++): ?>
                <div class="flex-none w-24 md:w-32 aspect-[4/3] bg-card rounded-lg border border-border overflow-hidden opacity-50 hover:opacity-100 transition cursor-pointer">
                     <?php if ( has_post_thumbnail() ) { the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover']); } ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- Large Images (Side by Side) -->
        <div class="grid md:grid-cols-2 gap-6 mb-6">
            <div class="aspect-[4/3] md:aspect-[4/3] rounded-xl overflow-hidden relative">
                <?php if ( has_post_thumbnail() ) {
                    the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']);
                } else { ?>
                    <div class="w-full h-full bg-card"></div>
                <?php } ?>
            </div>
            <div class="aspect-[4/3] md:aspect-[4/3] rounded-xl overflow-hidden relative">
                <?php if ( has_post_thumbnail() ) {
                    the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']);
                } else { ?>
                    <div class="w-full h-full bg-card"></div>
                <?php } ?>
            </div>
        </div>
        
        <!-- Pagination Arrows -->
        <div class="flex items-center justify-center gap-4 text-muted">
            <button class="p-2 border border-border rounded-full hover:bg-border transition hover:text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <div class="flex gap-2">
                <div class="w-2 h-2 rounded-full bg-primary"></div>
                <div class="w-2 h-2 rounded-full bg-border"></div>
                <div class="w-2 h-2 rounded-full bg-border"></div>
                <div class="w-2 h-2 rounded-full bg-border"></div>
                <div class="w-2 h-2 rounded-full bg-border"></div>
            </div>
            <button class="p-2 border border-border rounded-full hover:bg-border transition hover:text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>
    </div>

    <!-- Content Split Layout -->
    <div class="grid lg:grid-cols-12 gap-12">
        
        <!-- Left Column: Description & Features -->
        <div class="lg:col-span-8">
            <div class="bg-surface border border-border p-8 rounded-2xl mb-12">
                <h3 class="font-display text-2xl font-semibold text-white mb-4">Description</h3>
                <div class="text-muted leading-relaxed mb-8">
                    <?php the_content(); ?>
                </div>
                
                <div class="grid grid-cols-3 gap-4 border-t border-border pt-6">
                    <div>
                        <p class="text-muted text-xs uppercase tracking-wider mb-2 flex items-center gap-2">🛏️ Bedrooms</p>
                        <p class="text-white font-display text-2xl font-semibold"><?php echo str_pad($beds, 2, '0', STR_PAD_LEFT); ?></p>
                    </div>
                    <div class="border-l border-border pl-6">
                        <p class="text-muted text-xs uppercase tracking-wider mb-2 flex items-center gap-2">🛁 Bathrooms</p>
                        <p class="text-white font-display text-2xl font-semibold"><?php echo str_pad($baths, 2, '0', STR_PAD_LEFT); ?></p>
                    </div>
                    <div class="border-l border-border pl-6">
                        <p class="text-muted text-xs uppercase tracking-wider mb-2 flex items-center gap-2">📐 Area</p>
                        <p class="text-white font-display text-2xl font-semibold"><?php echo number_format((float)$area); ?> <span class="text-base text-muted font-normal">Square Feet</span></p>
                    </div>
                </div>
            </div>

            <!-- Key Features and Amenities -->
            <div class="bg-surface border border-border p-8 rounded-2xl mb-12">
                <h3 class="font-display text-2xl font-semibold text-white mb-8">Key Features and Amenities</h3>
                <ul class="grid md:grid-cols-2 gap-y-6 gap-x-8 text-muted">
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Expansive oceanfront terrace for outdoor entertaining
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Gourmet kitchen with top-of-the-line appliances
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Private beach access for morning strolls
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Master suite with a spa-inspired bathroom
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Private garage and ample storage space
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="text-primary mt-1">⚡</span>
                        Smart home technology integrated throughout
                    </li>
                </ul>
            </div>
            
            <!-- Comprehensive Pricing Details -->
            <div class="mt-4 mb-12">
                <h3 class="font-display text-2xl md:text-3xl font-semibold text-white mb-4">Comprehensive Pricing Details</h3>
                <p class="text-muted leading-relaxed mb-6">At Estatein, transparency is key. We want you to have a clear understanding of all costs associated with your property investment. Below, we break down the pricing for <?php the_title(); ?> to help you make an informed decision.</p>
                
                <div class="bg-surface border border-border p-4 rounded-xl flex items-start md:items-center gap-4 mb-10">
                    <span class="text-white font-medium bg-bg border border-border px-3 py-1 rounded">Note</span>
                    <p class="text-muted text-sm">The figures provided below are estimates and may vary depending on the property, location, and individual circumstances.</p>
                </div>

                <div class="grid lg:grid-cols-12 gap-8 lg:gap-12">
                    <!-- Left: Listing Price -->
                    <div class="lg:col-span-3">
                        <p class="text-muted text-sm mb-2">Listing Price</p>
                        <p class="font-display text-3xl font-bold text-white"><?php echo esc_html( ret_format_price( $price ) ); ?></p>
                    </div>

                    <!-- Right: Pricing Cards -->
                    <div class="lg:col-span-9 space-y-6">
                        
                        <!-- Additional Fees Card -->
                        <div class="bg-surface border border-border p-6 md:p-8 rounded-2xl">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-white font-medium text-lg">Additional Fees</h4>
                                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Learn More</button>
                            </div>
                            <div class="grid md:grid-cols-2 gap-x-8 gap-y-6 border-t border-border pt-6">
                                <div>
                                    <p class="text-muted text-sm mb-2">Property Transfer Tax</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$25,000</span> <span class="text-muted text-xs">Based on the sale price and local regulations</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Legal Fees</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$3,000</span> <span class="text-muted text-xs">Approximate cost for legal services, including title transfer</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Home Inspection</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$500</span> <span class="text-muted text-xs">Recommended for due diligence</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Property Insurance</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$1,200</span> <span class="text-muted text-xs">Annual cost for comprehensive property insurance</span></p>
                                </div>
                                <div class="md:col-span-2 border-t border-border pt-6">
                                    <p class="text-muted text-sm mb-2">Mortgage Fees</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">Varies</span> <span class="text-muted text-xs">If applicable, consult with your lender for specific details</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Costs Card -->
                        <div class="bg-surface border border-border p-6 md:p-8 rounded-2xl">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-white font-medium text-lg">Monthly Costs</h4>
                                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Learn More</button>
                            </div>
                            <div class="grid md:grid-cols-2 gap-x-8 gap-y-6 border-t border-border pt-6">
                                <div>
                                    <p class="text-muted text-sm mb-2">Property Taxes</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$1,250</span> <span class="text-muted text-xs">Approximate monthly property tax based on the sale price and local rates</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Homeowners' Association Fee</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$300</span> <span class="text-muted text-xs">Monthly fee for common area maintenance and security</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Initial Costs Card -->
                        <div class="bg-surface border border-border p-6 md:p-8 rounded-2xl">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-white font-medium text-lg">Total Initial Costs</h4>
                                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Learn More</button>
                            </div>
                            <div class="grid md:grid-cols-2 gap-x-8 gap-y-6 border-t border-border pt-6">
                                <div>
                                    <p class="text-muted text-sm mb-2">Listing Price</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl"><?php echo esc_html( ret_format_price( $price ) ); ?></span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Additional Fees</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$29,700</span> <span class="text-muted text-xs">Property transfer tax, legal fees, inspection, insurance</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Down Payment</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$250,000</span> <span class="text-muted text-xs">20%</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Mortgage Amount</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$1,000,000</span> <span class="text-muted text-xs">If applicable</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Expenses Card -->
                        <div class="bg-surface border border-border p-6 md:p-8 rounded-2xl">
                            <div class="flex justify-between items-center mb-6">
                                <h4 class="text-white font-medium text-lg">Monthly Expenses</h4>
                                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Learn More</button>
                            </div>
                            <div class="grid md:grid-cols-2 gap-x-8 gap-y-6 border-t border-border pt-6">
                                <div>
                                    <p class="text-muted text-sm mb-2">Property Taxes</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$1,250</span></p>
                                </div>
                                <div>
                                    <p class="text-muted text-sm mb-2">Homeowners' Association Fee</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">$300</span></p>
                                </div>
                                <div class="md:col-span-2 border-t border-border pt-6">
                                    <p class="text-muted text-sm mb-2">Mortgage Payment</p>
                                    <p class="flex items-baseline gap-2"><span class="text-white font-semibold text-xl">Varies</span> <span class="text-muted text-xs">Based on terms and interest rate (if applicable)</span></p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Column: Sidebar Form -->
        <div class="lg:col-span-4">
            <div class="bg-surface border border-border p-8 rounded-2xl sticky top-8">
                <h3 class="font-display text-xl font-semibold text-white mb-2">Inquire About <?php the_title(); ?></h3>
                <p class="text-muted text-sm mb-6">Interested in this property? Fill out the form below, and our real estate experts will get back to you.</p>
                
                <form class="space-y-4">
                    <input type="text" placeholder="First Name" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-primary">
                    <input type="text" placeholder="Last Name" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-primary">
                    <input type="email" placeholder="Email" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-primary">
                    <input type="tel" placeholder="Phone" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-primary">
                    
                    <div>
                        <select class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-muted text-sm focus:outline-none focus:border-primary appearance-none">
                            <option>Selected Property</option>
                            <option selected><?php the_title(); ?>, <?php echo esc_html($location); ?></option>
                        </select>
                    </div>
                    
                    <textarea placeholder="Message" rows="4" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-primary"></textarea>
                    
                    <div class="flex items-center gap-2 pb-2">
                        <input type="checkbox" id="terms" class="accent-primary rounded bg-bg border-border">
                        <label for="terms" class="text-muted text-xs">I agree with Terms of Use and Privacy Policy</label>
                    </div>
                    
                    <button type="button" class="w-full bg-primary hover:bg-primary-light text-white font-medium py-3 rounded-lg transition">Send Your Message</button>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- FAQ -->
<section class="max-w-7xl mx-auto px-6 py-24 border-t border-border">
    <div class="flex items-end justify-between mb-12">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">Frequently Asked Questions</p>
            </div>
            <h2 class="font-display text-3xl md:text-4xl font-semibold mb-4 text-white">Find answers to common questions about Estatein's services, property listings, and the real estate process.</h2>
        </div>
        <a href="#" class="hidden md:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All FAQ's
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- FAQ 1 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">How do I search for properties on Estatein?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Learn how to use our user-friendly search tools to find properties that match your criteria.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
        <!-- FAQ 2 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">What documents do I need to sell my property?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Find out about the necessary documentation for listing your property with us.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
        <!-- FAQ 3 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">How can I contact an Estatein agent?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Discover the different ways you can get in touch with our experienced agents.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
    </div>
    
    <div class="flex justify-between items-center border-t border-border mt-8 pt-6">
        <p class="text-muted text-sm">01 of 10</p>
        <div class="flex gap-2">
            <button class="p-2 border border-border rounded-full hover:bg-border transition text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="p-2 border border-border rounded-full hover:bg-border transition text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="max-w-7xl mx-auto px-6 py-24 border-y border-border">
    <div class="flex flex-col md:flex-row items-center justify-between gap-8 bg-surface p-10 md:p-16 rounded-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5"></div>
        <div class="relative z-10 max-w-3xl">
            <h2 class="font-display text-3xl md:text-5xl font-semibold mb-4 text-white">Start Your Real Estate Journey Today</h2>
            <p class="text-muted text-sm md:text-base leading-relaxed">Your dream property is just a click away. Whether you're looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way.</p>
        </div>
        <div class="relative z-10 shrink-0 w-full md:w-auto">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="block text-center px-6 py-3 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-light transition">
                Explore Properties
            </a>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
