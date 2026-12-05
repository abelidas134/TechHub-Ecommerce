let savedIds = [];

function paintHeart(button, isSaved) {
    if (isSaved) {
        button.innerHTML = '<i class="bi bi-heart-fill"></i>';
        button.style.color = 'var(--oc-red)';
        return;
    }

    button.innerHTML = '<i class="bi bi-heart"></i>';
    button.style.color = '';
}

function paintBigButton(button, isSaved) {
    if (isSaved) {
        button.innerHTML = '<i class="bi bi-heart-fill me-1"></i>Saved';
        return;
    }

    button.innerHTML = '<i class="bi bi-heart me-1"></i>Wishlist';
}

function toggleWishlist(productId, updateButtonVisual) {
    const alreadySaved = savedIds.includes(productId);
    const endpoint = alreadySaved
        ? 'wishlist/removeWishlist.php'
        : 'wishlist/addWishlist.php';

    postData(endpoint, { product_id: productId }, function (response) {
        if (response.error) {
            alert(response.error);
            return;
        }

        if (alreadySaved) {
            savedIds = savedIds.filter(function (id) {
                return id !== productId;
            });
        } else {
            savedIds.push(productId);
        }

        updateButtonVisual(!alreadySaved);
    });
}

function setupHeart(card) {
    const productId = Number(card.getAttribute('data-product-id'));
    const heartButton = card.querySelector('.wish-btn');

    if (!productId || !heartButton) {
        return;
    }

    paintHeart(heartButton, savedIds.includes(productId));

    heartButton.addEventListener('click', function () {
        toggleWishlist(productId, function (nowSaved) {
            paintHeart(heartButton, nowSaved);
        });
    });
}

function setupProductPageButton() {
    const urlParams = new URLSearchParams(window.location.search);
    const productId = Number(urlParams.get('id'));
    const wishButton = document.querySelector('main a.btn[href="wishlist.html"]');

    if (!productId || !wishButton) {
        return;
    }

    paintBigButton(wishButton, savedIds.includes(productId));

    wishButton.addEventListener('click', function (event) {
        event.preventDefault();

        toggleWishlist(productId, function (nowSaved) {
            paintBigButton(wishButton, nowSaved);
        });
    });
}

getData('wishlist/viewWishlist.php', function (response) {
    if (!response.error && Array.isArray(response.wishlist)) {
        for (let i = 0; i < response.wishlist.length; i++) {
            savedIds.push(Number(response.wishlist[i].product_id));
        }
    }

    const productCards = document.querySelectorAll('.product-card');
    for (let i = 0; i < productCards.length; i++) {
        setupHeart(productCards[i]);
    }

    setupProductPageButton();
});