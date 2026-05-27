<?php get_header(); ?>

<?php
// Build product catalogue as JSON for client-side filtering
$catalogue = [];
if ( class_exists( 'WooCommerce' ) ) {
	$all_products = wc_get_products( [ 'limit' => -1, 'status' => 'publish' ] );
	foreach ( $all_products as $p ) {
		$catalogue[ $p->get_id() ] = [
			'id'       => $p->get_id(),
			'name'     => $p->get_name(),
			'url'      => get_permalink( $p->get_id() ),
			'price'    => $p->get_price_html(),
			'img'      => wp_get_attachment_image_url( $p->get_image_id(), 'woocommerce_thumbnail' ),
			'img2'     => ( $gallery = $p->get_gallery_image_ids() ) ? wp_get_attachment_image_url( $gallery[0], 'woocommerce_thumbnail' ) : '',
			'inStock'  => $p->is_in_stock(),
		];
	}
}
?>

<main>

  <div class="wishlist-body">
    <div class="container">

      <h1 class="wishlist-page-title">Saved Items</h1>

      <div id="wishlist-empty" class="wishlist-empty" style="display:none;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="56" height="56">
          <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        <p class="wishlist-empty-title" style="margin:0 0 4px 0;line-height:1.1;"><strong>No saved items yet.</strong></p>
        <p style="margin:0;line-height:1.1;color:#0f0e0d;">Heart a pair of socks!</p>
        <a href="<?php echo esc_url( class_exists('WooCommerce') ? get_permalink( wc_get_page_id('shop') ) : home_url('/socks') ); ?>" class="btn btn-primary">Browse Socks</a>
      </div>

      <ul id="wishlist-grid" class="wishlist-list" style="display:none;"></ul>

    </div>
  </div>

</main>

<script>
(function () {
  var catalogue = <?php echo wp_json_encode( $catalogue ); ?>;
  var cartUrl   = <?php echo wp_json_encode( class_exists('WooCommerce') ? wc_get_cart_url() : home_url('/cart') ); ?>;

  function getFavIds() {
    var ids = [];
    for (var i = 0; i < localStorage.length; i++) {
      var k = localStorage.key(i);
      if (k && k.indexOf('lls_fav_') === 0 && localStorage.getItem(k) === '1') {
        ids.push( k.replace('lls_fav_', '') );
      }
    }
    return ids;
  }

  function ajaxAddToCart(btn, pid) {
    btn.disabled = true;
    btn.textContent = '✓ Added';
    btn.style.color = 'var(--c-primary)';
    fetch('/?wc-ajax=add_to_cart', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'product_id=' + pid + '&quantity=1'
    })
    .then(function(r){ return r.json(); })
    .then(function(data) {
      localStorage.setItem('lls_fav_' + pid, '1');
      window.dispatchEvent(new Event('llsFavUpdated'));
      if (typeof window.llsUpdateHeaderFav === 'function') window.llsUpdateHeaderFav();
      if (data && data.fragments) {
        Object.keys(data.fragments).forEach(function(sel) {
          var el = document.querySelector(sel);
          if (el) {
            var tmp = document.createElement('div');
            tmp.innerHTML = data.fragments[sel];
            el.parentNode.replaceChild(tmp.firstChild, el);
          }
        });
      }
      setTimeout(function() {
        btn.disabled = false;
        btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="15" height="15"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg> Add to Cart';
        btn.style.color = '';
      }, 4000);
    })
    .catch(function() {
      btn.disabled = false;
      btn.textContent = 'Add to Cart';
    });
  }

  function renderCard(p) {
    var price = p.inStock ? p.price : '<span class="sold-out-text">Sold Out</span>';
    var addToCart = p.inStock
      ? '<button class="wishlist-action-btn wishlist-cart-btn" data-pid="' + p.id + '">'
          + '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="15" height="15"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>'
          + ' Add to Cart'
        + '</button>'
      : '<span class="wishlist-action-btn wishlist-soldout-btn">Sold Out</span>';
    return '<li class="wishlist-item">'
      + '<a href="' + p.url + '" class="wishlist-item-thumb">'
        + '<img src="' + p.img + '" alt="' + p.name + '" loading="lazy">'
      + '</a>'
      + '<div class="wishlist-item-body">'
        + '<a href="' + p.url + '" class="wishlist-item-name">' + p.name + '</a>'
        + '<div class="wishlist-item-price">' + price + '</div>'
        + '<div class="wishlist-item-meta">'
          + '<span class="wishlist-meta-row">High-end material with 75% combed cotton</span>'
          + '<span class="wishlist-meta-row">Free standard shipping from $50 CAD</span>'
        + '</div>'
        + '<div class="wishlist-item-bottom">'
          + '<span class="wishlist-meta-row wishlist-size-row">'
            + '<span class="wishlist-meta-label">Size</span>'
            + '<span class="wishlist-size-btns">'
              + '<button class="wishlist-size-btn" data-id="' + p.id + '" data-size="Medium">Medium<small>EU 36–41</small></button>'
              + '<button class="wishlist-size-btn" data-id="' + p.id + '" data-size="Large">Large<small>EU 40–45</small></button>'
            + '</span>'
          + '</span>'
          + '<div class="wishlist-item-actions">'
            + addToCart
            + '<span class="wishlist-action-divider">|</span>'
            + '<button class="wishlist-action-btn wishlist-remove-btn lls-wishlist-remove" data-id="' + p.id + '">Remove</button>'
          + '</div>'
        + '</div>'
      + '</div>'
    + '</li>';
  }

  function render() {
    var ids   = getFavIds();
    var grid  = document.getElementById('wishlist-grid');
    var empty = document.getElementById('wishlist-empty');
    if (!grid || !empty) return;

    var cards = ids.filter(function(id){ return catalogue[id]; })
                   .map(function(id){ return renderCard(catalogue[id]); });

    if (cards.length === 0) {
      grid.style.display  = 'none';
      empty.style.display = 'flex';
    } else {
      empty.style.display = 'none';
      grid.innerHTML      = cards.join('');
      grid.style.display  = 'block';

      // Remove button
      grid.querySelectorAll('.lls-wishlist-remove').forEach(function(btn){
        btn.addEventListener('click', function(){
          var id = btn.dataset.id;
          localStorage.setItem('lls_fav_' + id, '0');
          window.dispatchEvent(new Event('llsFavUpdated'));
          if (typeof window.llsUpdateHeaderFav === 'function') window.llsUpdateHeaderFav();
          render();
        });
      });

      // Add to Cart buttons
      grid.querySelectorAll('.wishlist-cart-btn').forEach(function(btn){
        btn.addEventListener('click', function(){ ajaxAddToCart(btn, btn.dataset.pid); });
      });

      // Size buttons
      grid.querySelectorAll('.wishlist-size-btn').forEach(function(btn){
        var key = 'lls_size_' + btn.dataset.id;
        if (localStorage.getItem(key) === btn.dataset.size) btn.classList.add('wishlist-size-active');
        btn.addEventListener('click', function(){
          var siblings = btn.closest('.wishlist-size-btns').querySelectorAll('.wishlist-size-btn');
          siblings.forEach(function(s){ s.classList.remove('wishlist-size-active'); });
          btn.classList.add('wishlist-size-active');
          localStorage.setItem(key, btn.dataset.size);
        });
      });
    }
  }

  render();
  window.addEventListener('llsFavUpdated', render);
}());
</script>

<?php get_footer(); ?>
