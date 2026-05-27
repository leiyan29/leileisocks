<?php get_header(); ?>

<main class="info-page">

  <section class="info-hero">
    <div class="container">
      <h1 class="info-hero-title">Contact Us</h1>
    </div>
  </section>

  <div class="info-body">

    <div class="contact-info-box">
      <div class="contact-info-item">
        <span class="contact-info-label">General Inquiries</span>
        <span class="contact-info-value">hello@leileisocks.com</span>
      </div>
      <div class="contact-info-item">
        <span class="contact-info-label">Wholesale & Retail</span>
        <span class="contact-info-value">wholesale@leileisocks.com</span>
      </div>
      <div class="contact-info-item">
        <span class="contact-info-label">Press & Media</span>
        <span class="contact-info-value">press@leileisocks.com</span>
      </div>
      <div class="contact-info-item">
        <span class="contact-info-label">Response Time</span>
        <span class="contact-info-value">1–2 business days</span>
      </div>
      <div class="contact-info-item">
        <span class="contact-info-label">Hours</span>
        <span class="contact-info-value">Mon–Fri · 9 AM – 5 PM PST</span>
      </div>
      <div class="contact-info-item">
        <span class="contact-info-label">Based in</span>
        <span class="contact-info-value">Vancouver, BC, Canada</span>
      </div>
    </div>

    <div class="info-section">
      <h2 class="info-section-title">Before You Write</h2>
      <p>You may find an instant answer in our help pages:</p>
      <ul>
        <li><a href="<?php echo esc_url( home_url('/faq') ); ?>">Frequently Asked Questions</a> — orders, products, discounts, sizing</li>
        <li><a href="<?php echo esc_url( home_url('/shipping') ); ?>">Shipping Info</a> — delivery times, tracking, lost packages</li>
        <li><a href="<?php echo esc_url( home_url('/returns') ); ?>">Returns &amp; Exchanges</a> — how to return or swap a pair</li>
        <li><a href="<?php echo esc_url( home_url('/size-guide') ); ?>">Size Guide</a> — find your perfect fit</li>
        <li><a href="<?php echo esc_url( home_url('/care') ); ?>">Care Instructions</a> — washing, drying, storage</li>
      </ul>
    </div>

    <div class="info-section">
      <h2 class="info-section-title">Send Us a Message</h2>
      <?php if ( isset( $_GET['sent'] ) ) : ?>
        <p style="background:#f0fdf0;border:1px solid #76bd43;padding:16px 20px;border-radius:8px;color:#2d6a2d;font-weight:600;">
          ✓ Message received! We'll get back to you within 1–2 business days.
        </p>
      <?php else : ?>
      <form class="contact-grid" method="post" action="<?php echo esc_url( admin_url('admin-post.php') ); ?>">
        <input type="hidden" name="action" value="lls_contact_form">
        <?php wp_nonce_field( 'lls_contact_nonce', 'lls_nonce' ); ?>
        <div class="contact-field">
          <label for="cf-first">First Name *</label>
          <input type="text" id="cf-first" name="first_name" required placeholder="Lei">
        </div>
        <div class="contact-field">
          <label for="cf-last">Last Name *</label>
          <input type="text" id="cf-last" name="last_name" required placeholder="Lei">
        </div>
        <div class="contact-field full">
          <label for="cf-email">Email Address *</label>
          <input type="email" id="cf-email" name="email" required placeholder="you@example.com">
        </div>
        <div class="contact-field full">
          <label for="cf-subject">What can we help you with? *</label>
          <select id="cf-subject" name="subject" required>
            <option value="">Select a topic…</option>
            <option value="Order question">Order question</option>
            <option value="Shipping & tracking">Shipping &amp; tracking</option>
            <option value="Returns & exchanges">Returns &amp; exchanges</option>
            <option value="Product question">Product question</option>
            <option value="Sizing question">Sizing question</option>
            <option value="Custom order">Custom order</option>
            <option value="Wholesale inquiry">Wholesale inquiry</option>
            <option value="Press & media">Press &amp; media</option>
            <option value="Feedback">Feedback or suggestion</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="contact-field full">
          <label for="cf-order">Order Number (if applicable)</label>
          <input type="text" id="cf-order" name="order_number" placeholder="#12345">
        </div>
        <div class="contact-field full">
          <label for="cf-message">Your Message *</label>
          <textarea id="cf-message" name="message" required placeholder="Tell us how we can help…"></textarea>
        </div>
        <div class="contact-field full">
          <button type="submit" class="btn btn-primary" style="width:100%;padding:16px;font-size:15px;">Send Message</button>
        </div>
      </form>
      <?php endif; ?>
    </div>

    <div class="info-section">
      <h2 class="info-section-title">Find Us on Social</h2>
      <p>Have a quick question or just want to share your latest pair? Our team monitors DMs on Instagram and usually replies same day.</p>
      <ul>
        <li><strong>Instagram:</strong> <a href="https://instagram.com" target="_blank" rel="noopener">@leileisocks</a></li>
        <li><strong>Facebook:</strong> <a href="https://facebook.com" target="_blank" rel="noopener">Lei Lei Socks</a></li>
      </ul>
    </div>

  </div>
</main>

<?php get_footer(); ?>
