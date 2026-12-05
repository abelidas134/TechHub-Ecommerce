function escapeHtml(text) {
    if (text === null || text === undefined) {
        return '';
    }
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function showStars(rating) {
    const filled = Math.round(rating);
    return '★'.repeat(filled) + '☆'.repeat(5 - filled);
}

function formatDate(dateString) {
    const date = new Date(dateString.replace(' ', 'T'));
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function formatPrice(price) {
    return '₱' + Number(price).toLocaleString();
}

function statusBadge(status) {
    let color = 'b-gray';
    if (status === 'approved') {
        color = 'b-green';
    }
    if (status === 'pending') {
        color = 'b-amber';
    }
    const label = status.charAt(0).toUpperCase() + status.slice(1);
    return '<span class="badge-status ' + color + '">' + label + '</span>';
}

function getData(url, callback) {
    fetch('../' + url)
        .then(function (response) {
            return response.json();
        })
        .then(callback)
        .catch(function () {
            alert('Could not reach the server');
        });
}

function postData(url, data, callback) {
    fetch('../' + url, { method: 'POST', body: new URLSearchParams(data) })
        .then(function (response) {
            return response.json();
        })
        .then(callback)
        .catch(function () {
            alert('Could not reach the server');
        });
}
