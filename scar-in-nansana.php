<?php
$pageCategory = "Medical Dermatology";
$pageTitle = "Scar Treatment in Nansana";
$pageDescription = "Scar Treatment in Nansana";
$metaTitle = "Scar Treatment in Nansana | Refine Clinic";
$metaDescription = "Seeking experienced dermatologists for scar treatment in Nansana? Refine Skin & Body Clinic offers advanced medical dermatology treatments.";
$canonicalUrl = "https://refineskinandbody.com/scar-in-nansana";
$metaKeywords = "Scar Treatment in Nansana, Scar Treatment treatment in Kampal";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">

    <!-- Internal Link & Breadcrumb Bar -->
    <div class="bg-surface-warm/60 border-b border-brand/5 py-2.5 relative z-20">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10 flex flex-wrap items-center justify-between text-xs text-brand-muted gap-2">
            <div class="flex items-center gap-2">
                <a href="/" class="hover:text-accent transition-colors">Home</a>
                <span class="text-gray-300">/</span>
                <a href="/scar" class="hover:text-accent font-semibold text-brand-deeper transition-colors">Scar</a>
                <span class="text-gray-300">/</span>
                <span class="text-accent font-medium">Nansana Location</span>
            </div>
            <a href="/scar" class="inline-flex items-center gap-1.5 text-accent font-semibold hover:underline">
                <span>View Main Scar Page</span>
                <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <?php include 'includes/page-hero.php'; ?>

    <!-- Scar Removal Treatments? -->
    <section class="py-16 lg:py-24 bg-[#faf9f6] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-accent/10 rounded-full blur-[120px] -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-brand/5 rounded-full blur-[100px] translate-y-1/3 -translate-x-1/4 pointer-events-none"></div>
        
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 xl:gap-24 items-center">
                <div class="gs-reveal-text">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent/10 text-accent font-body text-xs tracking-[0.2em] uppercase mb-6 font-semibold border border-accent/20">
                        <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                        Scar Revision & Removal
                    </div>
                    <h2 class="text-section font-display text-brand-deeper mb-6 leading-[1.1]">What is <br/><i class="text-accent font-light">Scar Removal Treatments??</i></h2>
                    <p class="text-brand-muted font-body text-lg font-light leading-relaxed mb-10 max-w-xl">
                        Scarring is actually a natural step in the process of skin healing after the damage has been done. The problem is that the skin does not always heal in a desirable fashion, sometimes causing deformations and sometimes leading to marks which may be long lasting to permanent.
                    </p>
                    
                    <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl aspect-[16/10] sm:aspect-[4/3] w-full max-w-xl lg:max-w-none mx-auto gs-reveal-img-group group border border-brand/5">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-deeper/80 via-transparent to-transparent z-10 opacity-60 group-hover:opacity-40 transition-opacity duration-700 pointer-events-none"></div>
                        <img src="/assets/imagesfromsite/dermatology-new-09.webp" alt="Scar Revision & Removal at Refine Skin and Body Clinic." class="w-full h-full object-cover gs-reveal-img filter grayscale-[0.2] group-hover:grayscale-0 group-hover:scale-105 transition-all duration-1000" loading="lazy">
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute left-8 top-10 bottom-10 w-px bg-gradient-to-b from-brand/5 via-accent/30 to-brand/5 hidden sm:block"></div>
                    <div class="space-y-8 relative z-10">
                        <div class="flex gap-6 items-start gs-reveal-text">
    <div class="w-12 h-12 rounded-2xl bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0 text-accent text-lg">
        <i class="fa-solid fa-star"></i>
    </div>
    <div>
        <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-1.5">Advanced Technology</h4>
        <p class="text-brand-muted font-body text-sm font-light leading-relaxed">State-of-the-art laser and RF devices for effective scar reduction.</p>
    </div>
</div><div class="flex gap-6 items-start gs-reveal-text">
    <div class="w-12 h-12 rounded-2xl bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0 text-accent text-lg">
        <i class="fa-solid fa-user-md"></i>
    </div>
    <div>
        <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-1.5">Expert Dermatologists</h4>
        <p class="text-brand-muted font-body text-sm font-light leading-relaxed">Consult with experienced specialists who tailor treatments to your skin type.</p>
    </div>
</div><div class="flex gap-6 items-start gs-reveal-text">
    <div class="w-12 h-12 rounded-2xl bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0 text-accent text-lg">
        <i class="fa-solid fa-shield"></i>
    </div>
    <div>
        <h4 class="font-heading font-semibold text-brand-deeper text-lg mb-1.5">Safe & Proven</h4>
        <p class="text-brand-muted font-body text-sm font-light leading-relaxed">Clinically proven methods with minimal downtime and lasting results.</p>
    </div>
</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    

    

    <?php include 'includes/locations-selector.php'; ?>
    <?php include 'includes/appointment-form.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
<?php include 'includes/scripts.php'; ?>
