document.querySelectorAll(".is-interested-image").forEach(function (icon) {
    icon.style.cursor = "pointer";

    icon.addEventListener("click", function () {
        // list page par id icon mein hoti hai, detail page par URL mein
        var id = icon.getAttribute("property_id") ||
            new URLSearchParams(window.location.search).get("property_id");

        fetch("api/toggle_interested.php", {
            method: "POST",
            body: new URLSearchParams({ property_id: id })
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

                var count = icon.closest(".interested-container")
                    .querySelector(".interested-user-count");
                if (count) {
                    count.textContent = data.count;
                }
            })
            .catch(function () {
                alert("Something went wrong!");
            });
    });
});
