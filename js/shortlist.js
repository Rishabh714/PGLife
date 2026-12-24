// React component: Dashboard ki "My Interested Properties" list
var h = React.createElement;

function Stars(props) {
    var stars = [];
    for (var i = 0; i < 5; i++) {
        var type = "far fa-star";
        if (props.rating >= i + 0.8) type = "fas fa-star";
        else if (props.rating >= i + 0.3) type = "fas fa-star-half-alt";
        stars.push(h("i", { key: i, className: type }));
    }
    return h("div", { className: "star-container", title: props.rating }, stars);
}

function PropertyCard(props) {
    var p = props.property;
    var gender = p.gender === "male" || p.gender === "female" ? p.gender : "unisex";

    return h("div", { className: "property-card row" },
        h("div", { className: "image-container col-md-4" },
            h("img", { src: p.image, alt: p.name })),
        h("div", { className: "content-container col-md-8" },
            h("div", { className: "row no-gutters justify-content-between" },
                h(Stars, { rating: p.rating }),
                h("div", { className: "interested-container" },
                    h("i", {
                        className: "is-interested-image fas fa-heart",
                        style: { cursor: "pointer" },
                        title: "Remove from shortlist",
                        onClick: function () { props.onRemove(p.id); }
                    }))),
            h("div", { className: "detail-container" },
                h("div", { className: "property-name" }, p.name),
                h("div", { className: "property-address" }, p.address),
                h("div", { className: "property-gender" },
                    h("img", { src: "img/" + gender + ".png", alt: gender }))),
            h("div", { className: "row no-gutters" },
                h("div", { className: "rent-container col-6" },
                    h("div", { className: "rent" }, "₹ " + p.rent.toLocaleString("en-IN") + "/-"),
                    h("div", { className: "rent-unit" }, "per month")),
                h("div", { className: "button-container col-6" },
                    h("a", { href: "property_detail.php?property_id=" + p.id, className: "btn btn-primary" }, "View")))));
}

function Shortlist() {
    var state = React.useState(null);
    var properties = state[0];
    var setProperties = state[1];
    var errorState = React.useState("");
    var error = errorState[0];
    var setError = errorState[1];

    // Page khulte hi list AJAX se mangwao
    React.useEffect(function () {
        fetch("api/get_interested.php")
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message);
                setProperties(data.properties);
            })
            .catch(function () { setError("List load nahi ho payi."); });
    }, []);

    function remove(id) {
        fetch("api/toggle_interested.php", {
            method: "POST",
            body: new URLSearchParams({ property_id: id })
        })
            .then(function (response) { return response.json(); })
            .then(function (data) {
                if (!data.success) throw new Error(data.message);
                setProperties(function (list) {
                    return list.filter(function (p) { return p.id !== id; });
                });
            })
            .catch(function () { alert("Something went wrong!"); });
    }

    var content;
    if (error) {
        content = h("p", { className: "text-danger" }, error);
    } else if (properties === null) {
        content = h("div", { className: "text-center my-3" },
            h("div", { className: "spinner-border text-primary", role: "status" }),
            h("div", null, "Loading..."));
    } else if (properties.length === 0) {
        content = h("p", null, "No properties shortlisted yet.");
    } else {
        content = properties.map(function (p) {
            return h(PropertyCard, { key: p.id, property: p, onRemove: remove });
        });
    }

    return h("div", { className: "my-interested-properties" },
        h("div", { className: "page-container" },
            h("h1", null, "My Interested Properties"),
            content));
}

ReactDOM.createRoot(document.getElementById("shortlist-root")).render(h(Shortlist));
