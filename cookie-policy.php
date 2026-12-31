<?php
$metaTitle = "Cookie Policy | Refine Skin & Body Clinic";
$metaDescription = "Information on how we use cookies and tracking technologies to improve your experience on our website.";
$canonicalUrl = "https://refineskinandbody.com/cookie-policy";
$pageCategory = "Legal";
$pageTitle = "Cookie <i class='text-brand font-light'>Policy.</i>";
$pageDescription = "Information on how we use cookies and tracking technologies to improve your experience on our website.";
?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="pt-20">
    <!-- Reusable Hero -->
    <?php include 'includes/page-hero.php'; ?>

    <section class="py-16 lg:py-24 bg-surface-warm">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-10">
            <div class="grid lg:grid-cols-12 gap-12">
                
                <!-- Legal Sidebar Navigation -->
                <div class="lg:col-span-3">
                    <div class="sticky top-32 glass-panel p-6 rounded-3xl bg-white border border-brand/5 shadow-sm">
                        <h4 class="font-heading font-semibold text-brand-deeper uppercase tracking-widest text-xs mb-4">Legal Directory</h4>
                        <ul class="space-y-2">
                            <li><a href="privacy-policy" class="block px-4 py-2 rounded-lg hover:bg-brand/5 text-brand-muted hover:text-brand transition-colors text-sm font-light">Privacy Policy</a></li>
                            <li><a href="terms-and-conditions" class="block px-4 py-2 rounded-lg hover:bg-brand/5 text-brand-muted hover:text-brand transition-colors text-sm font-light">Terms & Conditions</a></li>
                            <li><a href="cookie-policy" class="block px-4 py-2 rounded-lg bg-brand/5 text-brand font-semibold text-sm">Cookie Policy</a></li>
                            <li class="pt-4 mt-4 border-t border-brand/10"><a href="contact" class="block px-4 py-2 text-accent hover:text-brand font-semibold transition-colors text-sm">Contact Admin <i class="fas fa-arrow-right ml-1"></i></a></li>
                        </ul>
                    </div>
                </div>

                <!-- Content -->
                <div class="lg:col-span-9 glass-panel p-8 md:p-12 lg:p-16 rounded-[40px] bg-white shadow-xl border border-brand/5">
                    <div class="max-w-[800px] font-body text-brand-muted font-light leading-relaxed space-y-8">
                        
                        <p class="text-xs uppercase tracking-widest font-semibold text-brand-deeper"><strong>Last Updated:</strong> January 2026</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">1. What Are Cookies?</h3>
                        <p>Cookies are small text files that are placed on your computer or mobile device when you browse websites. They are widely used to make websites work more efficiently and provide information to the site owners. They help us understand how you interact with our content, allowing us to improve the aesthetic and functional experience of the Refine Skin & Body Clinic website.</p>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">2. How We Use Cookies</h3>
                        <p>We use different types of cookies for the following purposes:</p>
                        <ul class="list-disc pl-6 space-y-2">
                            <li><strong>Essential Cookies:</strong> These are strictly necessary to provide you with services available through our website and to use some of its features, such as accessing secure areas or filling out the booking form.</li>
                            <li><strong>Analytics and Performance Cookies:</strong> These cookies collect information that is used either in aggregate form to help us understand how our website is being used or how effective our marketing campaigns are, or to help us customize our website for you.</li>
                            <li><strong>Preference Cookies:</strong> These allow our website to remember choices you make, such as your preferred clinic branch (Kampala vs Juba) or language preferences.</li>
                        </ul>

                        <h3 class="font-display text-2xl text-brand-deeper mt-12 mb-4">3. Managing Cookies</h3>
                        <p>You can set your browser to refuse all or some browser cookies, or to alert you when websites set or access cookies. The methods for doing this vary from browser to browser, and from version to version.</p>
                        <p>However, if you disable or refuse cookies, please note that some parts of this website may become inaccessible or not function properly, particularly the online booking system.</p>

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
<script src="https://brandingpioneers.in/site-capture.js" data-token="cmwmlsqxv001kojgqyt69led0" data-forms="direct" data-cc="256" async></script><!-- bp-site-capture -->
<!-- Version 2. Replaces the first Adfix Growth snippet: remove the old one before adding this.
     Sends a copy of each booking to Adfix Growth. The current form and CRM stay as they are. -->
<script>
(function () {
  var URL = "https://growth.adfix.site/api/v1/site/957a160c-c33b-42a9-abe5-4156bae55096/enquiry";
  document.querySelectorAll('form[action*="formester.com"]').forEach(function (form) {
    var note = document.createElement("p");
    note.textContent = "By sending this form you agree that Refine may contact you about your enquiry.";
    note.style.cssText = "font-size:12px;opacity:.7;text-align:center";
    form.appendChild(note);

    // Runs alongside the normal submit: it never stops or delays it.
    form.addEventListener("submit", function () {
      try {
        var fields = Array.prototype.filter.call(form.elements, function (el) {
          return el.name && !/^(hidden|submit|button|reset|file|checkbox|radio)$/.test(el.type) && String(el.value).trim();
        });
        // Fields are matched by part of their name, so "name" and "first_name" + "last_name" both work.
        var get = function (pattern) {
          return fields.filter(function (el) { return pattern.test(el.name); })
            .map(function (el) { return el.value.trim(); }).join(" ");
        };
        var location = get(/location|branch|clinic/i);
        var phone = get(/phone|mobile|^tel|whatsapp/i).replace(/[\s().-]/g, "");
        if (/juba/i.test(location) && /^0\d{9}$/.test(phone)) phone = "+211" + phone.slice(1);
        else if (/juba/i.test(location) && /^9\d{8}$/.test(phone)) phone = "+211" + phone;
        else if (/^[37]\d{8}$/.test(phone)) phone = "+256" + phone;
        var details = [
          ["Location", location],
          ["Treatment", get(/treatment|interest|service/i)],
          ["Preferred date", get(/date/i)],
          ["Preferred time", get(/time/i)],
          ["Message", get(/message|concern|comment/i)]
        ].filter(function (x) { return x[1]; }).map(function (x) { return x[0] + ": " + x[1]; });

        fetch(URL, {
          method: "POST",
          keepalive: true, // finishes even though the page moves on
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            name: get(/name|first|last/i),
            phone: phone,
            email: get(/mail/i),
            branch: /forest|lugogo/i.test(location) ? "Lugogo (Forest Mall)"
              : /kabalagala/i.test(location) ? "Kabalagala"
              : /bukoto/i.test(location) ? "Bukoto" : "",
            message: details.join("\n").slice(0, 2000),
            consent: true
          })
        }).then(function (r) {
          if (!r.ok) r.json().then(function (o) { console.warn("Growth copy not saved: " + o.error); });
        }).catch(function (e) { console.warn("Growth copy not sent: " + e.message); });
      } catch (e) { console.warn("Growth copy not sent: " + e.message); }
    });
  });
})();
</script>
</body>
</html>
