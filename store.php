<?php
/* ============================================================
   store.php  —  PAGE 4: STORE / DATABASE MANAGER
   Requirements: SELECT, ADD, DELETE, MODIFY, SORT (ORDER BY)
   PHP + MySQL with input sanitisation
   ============================================================ */
$pageTitle = 'Store';
session_start();

/* ════════════════════════════════
   ACTION HISTORY STACK (data structure)
   Uses PHP session as a stack (LIFO)
   array_push() to add, display last 5 actions
   ════════════════════════════════ */
if (!isset($_SESSION['actionStack'])) {
    $_SESSION['actionStack'] = [];
}
if (isset($_GET['clearstack'])) {
    $_SESSION['actionStack'] = [];
    header('Location: store.php');
    exit;
}

include 'includes/header.php';
include 'includes/db.php';

$message = '';
$messageType = '';

/* ════════════════════════════════
   ADD a new product (INSERT)
   ════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $categoryID  = (int)$_POST['categoryID'];
    $productCode = htmlspecialchars(trim(mysqli_real_escape_string($conn, $_POST['productCode'])));
    $productName = htmlspecialchars(trim(mysqli_real_escape_string($conn, $_POST['productName'])));
    $listPrice   = (float)$_POST['listPrice'];

    if ($categoryID && $productCode && $productName && $listPrice > 0) {
        $sql = "INSERT INTO products (categoryID, productCode, productName, listPrice)
                VALUES ($categoryID, '$productCode', '$productName', $listPrice)";
        if (mysqli_query($conn, $sql)) {
            $message = '✅ Product "' . $productName . '" added successfully!';
            $messageType = 'success';
            array_push($_SESSION['actionStack'], '➕ Added: ' . $productName);
            if (count($_SESSION['actionStack']) > 5) array_shift($_SESSION['actionStack']);
        } else {
            $message = '❌ Error adding product: ' . htmlspecialchars(mysqli_error($conn));
            $messageType = 'error';
        }
    } else {
        $message = '⚠ Please fill in all fields correctly.';
        $messageType = 'warning';
    }
}

/* ════════════════════════════════
   DELETE a product
   ════════════════════════════════ */
if (isset($_GET['delete'])) {
    $id  = (int)$_GET['delete'];
    $sql = "DELETE FROM products WHERE productID = $id";
    if (mysqli_query($conn, $sql)) {
        $message = '🗑 Product deleted.';
        $messageType = 'success';
        array_push($_SESSION['actionStack'], '🗑 Deleted product ID: ' . $id);
        if (count($_SESSION['actionStack']) > 5) array_shift($_SESSION['actionStack']);
    } else {
        $message = '❌ Delete failed: ' . htmlspecialchars(mysqli_error($conn));
        $messageType = 'error';
    }
}

/* ════════════════════════════════
   MODIFY / UPDATE a product
   ════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'modify') {
    $productID   = (int)$_POST['productID'];
    $categoryID  = (int)$_POST['categoryID'];
    $productCode = htmlspecialchars(trim(mysqli_real_escape_string($conn, $_POST['productCode'])));
    $productName = htmlspecialchars(trim(mysqli_real_escape_string($conn, $_POST['productName'])));
    $listPrice   = (float)$_POST['listPrice'];

    if ($productID && $categoryID && $productCode && $productName && $listPrice > 0) {
        $sql = "UPDATE products
                SET categoryID='$categoryID', productCode='$productCode',
                    productName='$productName', listPrice='$listPrice'
                WHERE productID=$productID";
        if (mysqli_query($conn, $sql)) {
            $message = '✏️ Product updated successfully!';
            $messageType = 'success';
            array_push($_SESSION['actionStack'], '✏️ Modified: ' . $productName);
            if (count($_SESSION['actionStack']) > 5) array_shift($_SESSION['actionStack']);
        } else {
            $message = '❌ Update failed: ' . htmlspecialchars(mysqli_error($conn));
            $messageType = 'error';
        }
    }
}

/* ════════════════════════════════
   SORT — ORDER BY
   ════════════════════════════════ */
$sortOrder  = isset($_GET['sort']) && $_GET['sort'] === 'desc' ? 'DESC' : 'ASC';
$sortColumn = isset($_GET['col'])  && in_array($_GET['col'], ['productName','listPrice','productCode','categoryID']) ? $_GET['col'] : 'productName';

/* ════════════════════════════════
   SELECT — fetch all products
   ════════════════════════════════ */
$productsSql = "SELECT p.productID, p.productCode, p.productName, p.listPrice,
                       c.categoryID, c.categoryName
                FROM products p
                JOIN categories c ON p.categoryID = c.categoryID
                ORDER BY $sortColumn $sortOrder";
$productsResult = mysqli_query($conn, $productsSql);

/* ════════════════════════════════
   Fetch categories for dropdowns
   ════════════════════════════════ */
$catResult = mysqli_query($conn, "SELECT * FROM categories ORDER BY categoryName ASC");
$categories = [];
while ($row = mysqli_fetch_assoc($catResult)) {
    $categories[] = $row;
}

/* ════════════════════════════════
   Fetch product for editing
   ════════════════════════════════ */
$editProduct = null;
if (isset($_GET['edit'])) {
    $editID = (int)$_GET['edit'];
    $editResult = mysqli_query($conn, "SELECT * FROM products WHERE productID = $editID");
    if ($editResult) $editProduct = mysqli_fetch_assoc($editResult);
}
?>

<main id="mainContent">

  <section class="page-hero" aria-labelledby="storeHeroTitle">
    <div class="container">
      <p class="hero-tagline">Design Products</p>
      <h1 class="hero-title" id="storeHeroTitle">OUR <span>STORE</span></h1>
    </div>
  </section>

  <section class="py-5" aria-label="Product database manager">
    <div class="container">

      <!-- ── STATUS MESSAGE ── -->
      <?php if ($message): ?>
      <div role="alert" class="store-msg store-msg--<?php echo $messageType; ?>">
        <?php echo $message; ?>
      </div>
      <?php endif; ?>

      <div class="row g-4">

        <!-- ── PRODUCT TABLE (SELECT + SORT) ── -->
        <div class="col-lg-8">
          <div class="store-panel">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
              <h2 class="section-title store-table-heading">Product <span>List</span></h2>
              <div class="d-flex gap-2 flex-wrap" role="group" aria-label="Sort products">
                <a href="store.php?col=productName&sort=asc"
                   class="btn-ps-outline btn-sort"
                   aria-label="Sort products A to Z">⬆ A–Z</a>
                <a href="store.php?col=productName&sort=desc"
                   class="btn-ps-outline btn-sort"
                   aria-label="Sort products Z to A">⬇ Z–A</a>
                <a href="store.php?col=listPrice&sort=asc"
                   class="btn-ps-outline btn-sort"
                   aria-label="Sort by price low to high">$ Low</a>
                <a href="store.php?col=listPrice&sort=desc"
                   class="btn-ps-outline btn-sort"
                   aria-label="Sort by price high to low">$ High</a>
              </div>
            </div>

            <p class="sort-info">
              Sorted by: <strong><?php echo $sortColumn; ?></strong>
              (<?php echo $sortOrder; ?>)
            </p>

            <div class="table-scroll">
              <table class="ps-table" aria-label="Products database table">
                <thead>
                  <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Code</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Category</th>
                    <th scope="col">Price</th>
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($productsResult && mysqli_num_rows($productsResult) > 0):
                    while ($p = mysqli_fetch_assoc($productsResult)): ?>
                  <tr>
                    <td class="td-product-id"><?php echo $p['productID']; ?></td>
                    <td class="td-product-code"><?php echo htmlspecialchars($p['productCode']); ?></td>
                    <td><strong><?php echo htmlspecialchars($p['productName']); ?></strong></td>
                    <td><span class="ps-badge"><?php echo htmlspecialchars($p['categoryName']); ?></span></td>
                    <td class="td-product-price">$<?php echo number_format($p['listPrice'], 2); ?></td>
                    <td>
                      <div class="d-flex gap-2 flex-wrap">
                        <a href="store.php?edit=<?php echo $p['productID']; ?>"
                           class="btn-ps-gold btn-edit"
                           aria-label="Edit <?php echo htmlspecialchars($p['productName']); ?>">
                          ✏ Edit
                        </a>
                        <a href="store.php?delete=<?php echo $p['productID']; ?>"
                           class="btn-ps-primary btn-delete"
                           aria-label="Delete <?php echo htmlspecialchars($p['productName']); ?>"
                           onclick="return confirm('Delete <?php echo htmlspecialchars(addslashes($p['productName'])); ?>?')">
                          🗑 Delete
                        </a>
                      </div>
                    </td>
                  </tr>
                  <?php endwhile;
                  else: ?>
                  <tr>
                    <td colspan="6" class="td-empty">
                      No products found. Add one using the form →
                    </td>
                  </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- ── FORMS: ADD / MODIFY ── -->
        <div class="col-lg-4">

          <!-- MODIFY FORM (shown when editing) -->
          <?php if ($editProduct): ?>
          <div class="store-panel--modify">
            <h3 class="form-heading">
              ✏ <span class="accent-gold">Modify</span> Product
            </h3>
            <form method="POST" action="store.php" aria-label="Modify existing product form">
              <input type="hidden" name="action" value="modify">
              <input type="hidden" name="productID" value="<?php echo $editProduct['productID']; ?>">
              <div class="ps-form-group">
                <label for="modCatID">Category</label>
                <select name="categoryID" id="modCatID" required aria-required="true">
                  <?php foreach ($categories as $c): ?>
                  <option value="<?php echo $c['categoryID']; ?>"
                    <?php echo $c['categoryID'] == $editProduct['categoryID'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['categoryName']); ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="ps-form-group">
                <label for="modCode">Product Code</label>
                <input type="text" name="productCode" id="modCode" required aria-required="true"
                       value="<?php echo htmlspecialchars($editProduct['productCode']); ?>" maxlength="20">
              </div>
              <div class="ps-form-group">
                <label for="modName">Product Name</label>
                <input type="text" name="productName" id="modName" required aria-required="true"
                       value="<?php echo htmlspecialchars($editProduct['productName']); ?>" maxlength="150">
              </div>
              <div class="ps-form-group">
                <label for="modPrice">Price ($)</label>
                <input type="number" name="listPrice" id="modPrice" required aria-required="true"
                       min="0.01" step="0.01"
                       value="<?php echo $editProduct['listPrice']; ?>">
              </div>
              <div class="form-btn-row">
                <button type="submit" class="btn-ps-gold" aria-label="Save changes to product">💾 Save Changes</button>
                <a href="store.php" class="btn-ps-outline btn-cancel" aria-label="Cancel editing">Cancel</a>
              </div>
            </form>
          </div>
          <?php endif; ?>

          <!-- ADD PRODUCT FORM (INSERT) -->
          <div class="store-panel">
            <h3 class="form-heading">
              + Add <span class="accent-cyan">Product</span>
            </h3>
            <form method="POST" action="store.php" aria-label="Add new product to database">
              <input type="hidden" name="action" value="add">
              <div class="ps-form-group">
                <label for="addCatID">Category</label>
                <select name="categoryID" id="addCatID" required aria-required="true">
                  <option value="">— Select Category —</option>
                  <?php foreach ($categories as $c): ?>
                  <option value="<?php echo $c['categoryID']; ?>"><?php echo htmlspecialchars($c['categoryName']); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="ps-form-group">
                <label for="addCode">Product Code</label>
                <input type="text" name="productCode" id="addCode" placeholder="e.g. UI-001" required aria-required="true" maxlength="20">
              </div>
              <div class="ps-form-group">
                <label for="addName">Product Name</label>
                <input type="text" name="productName" id="addName" placeholder="e.g. Logo Design Package" required aria-required="true" maxlength="150">
              </div>
              <div class="ps-form-group">
                <label for="addPrice">Price ($)</label>
                <input type="number" name="listPrice" id="addPrice" placeholder="0.00" required aria-required="true" min="0.01" step="0.01">
              </div>
              <button type="submit" class="btn-ps-primary w-100" aria-label="Add new product to database">
                + Add Product
              </button>
            </form>
          </div>

        </div><!-- /col -->
      </div><!-- /row -->

      <!-- ── ACTION HISTORY STACK ── -->
      <?php if (!empty($_SESSION['actionStack'])): ?>
      <div class="action-stack-panel fade-in">
        <h3 class="action-stack-heading">
          Recent <span class="accent-cyan">Actions</span>
          <span class="action-stack-sub"> (Stack — LIFO)</span>
        </h3>
        <ul class="action-stack-list" aria-label="Recent action history stack">
          <?php foreach (array_reverse($_SESSION['actionStack']) as $action): ?>
          <li class="action-stack-item"><?php echo htmlspecialchars($action); ?></li>
          <?php endforeach; ?>
        </ul>
        <a href="store.php?clearstack=1" class="action-stack-clear" aria-label="Clear action history">Clear history</a>
      </div>
      <?php endif; ?>

    </div><!-- /container -->
  </section>

</main>

<?php
mysqli_close($conn);
include 'includes/footer.php';
?>
