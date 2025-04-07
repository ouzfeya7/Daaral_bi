<?php 
$pageTitle = "Mes Commandes";
include 'components/header.php';

// Simulation des données de commandes
$orders = [
    [
        'id' => '12345',
        'product_name' => 'Mouton Ladoum',
        'price' => 250000,
        'status' => 'Livré'
    ],
    [
        'id' => '12346',
        'product_name' => 'Poulet Fermier',
        'price' => 15000,
        'status' => 'En cours'
    ]
];
?>

<div class="orders-page">
    <div class="container">
        <h1 class="page-title">Mes Commandes</h1>
        <p>Voici la liste de vos commandes récentes.</p>
        <div class="order-list">
            <?php foreach ($orders as $order): ?>
                <div class="order-item">
                    <h3>Commande #<?php echo $order['id']; ?></h3>
                    <p>Produit: <?php echo $order['product_name']; ?></p>
                    <p>Prix: <?php echo number_format($order['price'], 0, ',', ' '); ?> FCFA</p>
                    <p>Statut: <?php echo $order['status']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="index.php" class="btn-primary">Retour à l'accueil</a>
    </div>
</div>

<?php include 'components/footer.php'; ?> 