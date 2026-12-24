<?php
session_start();
require "includes/database_connect.php";

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
$city_name = isset($_GET["city"]) ? $_GET["city"] : '';
if ($city_name == 'Bengaluru') {
    $city_name = 'Bangalore';
}

$safe_city = mysqli_real_escape_string($conn, $city_name);
$sql_1 = "SELECT * FROM cities WHERE name = '$safe_city'";
$result_1 = mysqli_query($conn, $sql_1);
if (!$result_1) {
    echo "Something went wrong!";
    return;
}
$city = mysqli_fetch_assoc($result_1);
if (!$city) {
    echo "Sorry! We do not have any PG listed in this city.";
    return;
}
$city_id = (int) $city['id'];
$city_name = $city['name'];

// filters: sirf allowed values hi query mein jaati hain
$gender = isset($_GET['gender']) ? $_GET['gender'] : '';
if (!in_array($gender, ['male', 'female', 'unisex'])) {
    $gender = '';
}
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
if (!in_array($sort, ['high', 'low'])) {
    $sort = '';
}
$budget = isset($_GET['budget']) ? (int) $_GET['budget'] : 0;
if ($budget < 0) {
    $budget = 0;
}

$sql_2 = "SELECT * FROM properties WHERE city_id = $city_id";
if ($gender != '') {
    $sql_2 .= " AND gender = '$gender'";
}
if ($budget > 0) {
    $sql_2 .= " AND rent <= $budget";
}
if ($sort == 'high') {
    $sql_2 .= " ORDER BY rent DESC";
} elseif ($sort == 'low') {
    $sql_2 .= " ORDER BY rent ASC";
}

// current filters ke saath link banata hai
function filter_link($changes)
{
    global $city_name, $gender, $sort, $budget;
    $params = array_merge(['city' => $city_name, 'gender' => $gender, 'sort' => $sort, 'budget' => $budget ?: ''], $changes);
    return htmlspecialchars('property_list.php?' . http_build_query($params));
}
$result_2 = mysqli_query($conn, $sql_2);
if (!$result_2) {
    echo "Something went wrong!";
    return;
}
$properties = mysqli_fetch_all($result_2, MYSQLI_ASSOC);


$sql_3 = "SELECT * 
            FROM interested_users_properties iup
            INNER JOIN properties p ON iup.property_id = p.id
            WHERE p.city_id = $city_id";
$result_3 = mysqli_query($conn, $sql_3);
if (!$result_3) {
    echo "Something went wrong!";
    return;
}
$interested_users_properties = mysqli_fetch_all($result_3, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Best PG's in <?php echo $city_name ?> | PG Life</title>

    <?php
    include "includes/head_links.php";
    ?>
    <link href="css/property_list.css" rel="stylesheet" />
</head>

<body>
    <?php
    include "includes/header.php";
    ?>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb py-2">
            <li class="breadcrumb-item">
                <a href="index.php">Home</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <?php echo $city_name; ?>
            </li>
        </ol>
    </nav>

    <div class="page-container">
        <div class="filter-bar row justify-content-around">
            <div class="col-auto" data-toggle="modal" data-target="#filter-modal">
                <img src="img/filter.png" alt="filter" />
                <span>Filter</span>
            </div>
<div class="col-auto">
                <a class="filter-link text-reset" data-key="sort" data-value="high" href="<?= filter_link(['sort' => 'high']) ?>">
                    <img src="img/desc.png" alt="sort-desc" />
                    <span>Highest rent first</span>
                </a>
            </div>
            <div class="col-auto">
                <a class="filter-link text-reset" data-key="sort" data-value="low" href="<?= filter_link(['sort' => 'low']) ?>">
                    <img src="img/asc.png" alt="sort-asc" />
                    <span>Lowest rent first</span>
                </a>
            </div>
        </div>

        <div id="loading" class="text-center my-3" style="display:none">
            <div class="spinner-border text-primary" role="status"></div>
            <div>Loading...</div>
        </div>

        <div id="property-results">
        <p class="text-muted my-2">
            <?= count($properties) ?> PG found
            <?= $gender ? ' | ' . ucfirst($gender) : '' ?>
            <?= $budget ? ' | Budget up to ₹' . number_format($budget) : '' ?>
            <?= $sort ? ($sort == 'high' ? ' | Highest rent first' : ' | Lowest rent first') : '' ?>
        </p>

        <?php
        foreach ($properties as $property) {
            $property_images = glob("img/properties/" . $property['id'] . "/*");
        ?>
            <div class="property-card property-id-<?= $property['id'] ?> row">
                <div class="image-container col-md-4">
                    <img src="<?= $property_images[0] ?>" />
                </div>
                <div class="content-container col-md-8">
                    <div class="row no-gutters justify-content-between">
                        <?php
                        $total_rating = ($property['rating_clean'] + $property['rating_food'] + $property['rating_safety']) / 3;
                        $total_rating = round($total_rating, 1);
                        ?>
                        <div class="star-container" title="<?= $total_rating ?>">
                            <?php
                            $rating = $total_rating;
                            for ($i = 0; $i < 5; $i++) {
                                if ($rating >= $i + 0.8) {
                            ?>
                                    <i class="fas fa-star"></i>
                                <?php
                                } elseif ($rating >= $i + 0.3) {
                                ?>
                                    <i class="fas fa-star-half-alt"></i>
                                <?php
                                } else {
                                ?>
                                    <i class="far fa-star"></i>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <div class="interested-container">
                            <?php
                            $interested_users_count = 0;
                            $is_interested = false;
                            foreach ($interested_users_properties as $interested_user_property) {
                                if ($interested_user_property['property_id'] == $property['id']) {
                                    $interested_users_count++;

                                    if ($interested_user_property['user_id'] == $user_id) {
                                        $is_interested = true;
                                    }
                                }
                            }

                            if ($is_interested) {
                            ?>
                                <i class="is-interested-image fas fa-heart" property_id="<?= $property['id'] ?>"></i>
                            <?php
                            } else {
                            ?>
                                <i class="is-interested-image far fa-heart" property_id="<?= $property['id'] ?>"></i>
                            <?php
                            }
                            ?>
                            <div class="interested-text">
                                <span class="interested-user-count"><?= $interested_users_count ?></span> interested
                            </div>
                        </div>
                    </div>
                    <div class="detail-container">
                        <div class="property-name"><?= $property['name'] ?></div>
                        <div class="property-address"><?= $property['address'] ?></div>
                        <div class="property-gender">
                            <?php
                            if ($property['gender'] == "male") {
                            ?>
                                <img src="img/male.png" />
                            <?php
                            } elseif ($property['gender'] == "female") {
                            ?>
                                <img src="img/female.png" />
                            <?php
                            } else {
                            ?>
                                <img src="img/unisex.png" />
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="row no-gutters">
                        <div class="rent-container col-6">
                            <div class="rent">₹ <?= number_format($property['rent']) ?>/-</div>
                            <div class="rent-unit">per month</div>
                        </div>
                        <div class="button-container col-6">
                            <a href="property_detail.php?property_id=<?= $property['id'] ?>" class="btn btn-primary">View</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php
        }

        if (count($properties) == 0) {
        ?>
            <div class="no-property-container">
                <p>No PG to list</p>
            </div>
        <?php
        }
        ?>
        </div>
    </div>

    <div class="modal fade" id="filter-modal" tabindex="-1" role="dialog" aria-labelledby="filter-heading" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="filter-heading">Filters</h3>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <h5>Gender</h5>
                    <hr />
                    <div>
                        <?php foreach (['' => 'No Filter', 'unisex' => 'Unisex', 'male' => 'Male', 'female' => 'Female'] as $value => $label) { ?>
                            <a class="filter-link btn btn-outline-dark" data-dismiss="modal" data-key="gender" data-value="<?= $value ?>" href="<?= filter_link(['gender' => $value]) ?>"><?= $label ?></a>
                        <?php } ?>
                    </div>

                    <h5 class="mt-4">Budget (max rent per month)</h5>
                    <hr />
                    <div>
                        <?php foreach ([0 => 'Any', 8000 => 'Up to ₹8,000', 10000 => 'Up to ₹10,000', 12000 => 'Up to ₹12,000', 15000 => 'Up to ₹15,000'] as $value => $label) { ?>
                            <a class="filter-link btn btn-outline-dark mb-2" data-dismiss="modal" data-key="budget" data-value="<?= $value ?: '' ?>" href="<?= filter_link(['budget' => $value ?: '']) ?>"><?= $label ?></a>
                        <?php } ?>
                    </div>
                </div>

                <div class="modal-footer">
                    <button data-dismiss="modal" class="btn btn-success">Okay</button>
                </div>
            </div>
        </div>
    </div>

    <?php
    include "includes/signup_modal.php";
    include "includes/login_modal.php";
    include "includes/footer.php";
    ?>

    <script type="text/javascript" src="js/property_list.js"></script>
</body>

</html>