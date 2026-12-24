var results = document.getElementById("property-results");
var loading = document.getElementById("loading");
var latestRequest = 0;

// Ek hi listener poore page par, taaki AJAX se aaye naye cards par bhi ♡ chale
document.addEventListener("click", function (event) {
    var link = event.target.closest(".filter-link");
    if (link) {
        event.preventDefault();
        applyFilter(link.dataset.key, link.dataset.value);
        return;
    }

    var heart = event.target.closest(".is-interested-image");
    if (heart) {
        toggleInterested(heart);
    }
});

function applyFilter(key, value) {
    var url = new URL(window.location.href);
    url.searchParams.set(key, value);
    history.replaceState(null, "", url);

    var request = ++latestRequest;
    loading.style.display = "block";
    results.style.opacity = "0.4";

    fetch(url)
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            if (request !== latestRequest) return;
            var page = new DOMParser().parseFromString(html, "text/html");
            var fresh = page.getElementById("property-results");
            if (!fresh) throw new Error("no results");
            results.innerHTML = fresh.innerHTML;
        })
        .catch(function () {
            alert("Something went wrong!");
        })
        .finally(function () {
            if (request !== latestRequest) return;
            loading.style.display = "none";
            results.style.opacity = "1";
        });
}

function toggleInterested(icon) {
    fetch("api/toggle_interested.php", {
        method: "POST",
        body: new URLSearchParams({ property_id: icon.getAttribute("property_id") })
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (data) {
            if (!data.success) {
                alert(data.message);
                return;
            }
            icon.classList.toggle("fas", data.interested);
            icon.classList.toggle("far", !data.interested);
            icon.closest(".interested-container")
                .querySelector(".interested-user-count").textContent = data.count;
        })
        .catch(function () {
            alert("Something went wrong!");
        });
}
