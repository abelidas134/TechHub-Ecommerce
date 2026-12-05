const grid = document.querySelector('main .row.g-3');
const countText = document.querySelector('.page-banner p');

function makeCard(item) {
    const stock = Number(item.stock);
    let stockHtml = '<span class="stock stock-in">In stock</span>';
    if (stock <= 0) {
        stockHtml = '<span class="stock stock-out">Out of stock</span>';
    } else if (stock <= 5) {
        stockHtml = '<span class="stock stock-low">Low stock — only ' + stock + ' left</span>';
    }

    let ratingHtml = '<div class="stars"><span>No reviews yet</span></div>';
    if (item.total_reviews > 0) {
        ratingHtml = `<div class="stars">${showStars(item.average_rating)}
            <span>${Number(item.average_rating).toFixed(1)} (${item.total_reviews})</span></div>`;
    }

    let imageHtml = '<div class="ph-img ph-4x3"></div>';
    if (item.image) {
        imageHtml = `<img src="${escapeHtml(item.image)}" alt="" class="w-100">`;
    }

    return `
    <div class="col-6 col-md-4 col-lg-3 d-flex">
      <article class="product-card w-100">
        <div class="product-media">${imageHtml}
          <button class="wish-btn" type="button" aria-label="Remove" data-remove data-id="${item.product_id}" style="color:var(--oc-red)"><i class="bi bi-heart-fill"></i></button>
        </div>
        <div class="p-3 d-flex flex-column flex-grow-1">
          <h3 class="product-name"><a href="product.html?id=${item.product_id}">${escapeHtml(item.name)}</a></h3>
          ${ratingHtml}
          <div class="product-price">${formatPrice(item.price)}</div>
          ${stockHtml}
          <div class="mt-auto pt-3">
            <a href="cart.html" class="btn btn-primary btn-sm w-100"><i class="bi bi-cart2 me-1"></i>Add to Cart</a>
            <button class="btn btn-outline-secondary btn-sm w-100 mt-2" type="button" data-remove data-id="${item.product_id}"><i class="bi bi-trash me-1"></i>Remove</button>
          </div>
        </div>
      </article>
    </div>`;
}

function removeItem(productId) {
    postData('wishlist/removeWishlist.php', { product_id: productId }, function (data) {
        if (data.error) {
            alert(data.error);
            return;
        }
        loadWishlist();
    });
}

function addRemoveClick(button) {
    const productId = button.getAttribute('data-id');
    button.addEventListener('click', function () {
        removeItem(productId);
    });
}

function loadWishlist() {
    getData('wishlist/viewWishlist.php', function (data) {
        if (data.error) {
            countText.textContent = '0 saved products';
            grid.innerHTML = '<p class="text-muted">' + escapeHtml(data.error) + '</p>';
            return;
        }

        const items = data.wishlist;
        let html = '';
        for (let i = 0; i < items.length; i++) {
            html += makeCard(items[i]);
        }
        if (items.length === 0) {
            html = '<p class="text-muted">Your wishlist is empty.</p>';
        }

        countText.textContent = items.length + (items.length === 1 ? ' saved product' : ' saved products');
        grid.innerHTML = html;

        const removeButtons = grid.querySelectorAll('[data-remove]');
        for (let i = 0; i < removeButtons.length; i++) {
            addRemoveClick(removeButtons[i]);
        }
    });
}

loadWishlist();
