<?php

error_reporting(0);
ini_set('display_errors', 0);

// Configuration de la base de données
$host = 'localhost'; // Serveur de base de données
$dbname = 'pharmacy_stock_db'; // Nom de la base de données
$username = 'root';            // Nom d'utilisateur MySQL
$password = '';                // Mot de passe MySQL (vide par défaut sur XAMPP)

/// En-têtes CORS pour permettre les requêtes depuis Flutter
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Gestion des requêtes OPTIONS (prépare le CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Erreur de connexion à la base de données
    echo json_encode(['error' => 'Erreur de connexion à la base de données: ' . $e->getMessage()]);
    http_response_code(500);
    exit();
}

// Récupération de l'action demandée
$action = $_POST['action'] ?? '';

switch ($action) {

    // ================================
    // AUTHENTIFICATION
    // ================================

    case 'login':
        login();
        break;

    // ================================
    // GESTION DES MÉDICAMENTS
    // ================================

    case 'list_all_medicines':
        listAllMedicines();
        break;

    case 'list_medicines_by_category':
        listMedicinesByCategory();
        break;

    case 'list_out_of_stock_medicines':
        listOutOfStockMedicines();
        break;

    case 'add_medicine':
        addMedicine();
        break;

    case 'update_medicine':
        updateMedicine();
        break;

    case 'delete_medicine':
        deleteMedicine();
        break;

    // ================================
    // GESTION DES CATÉGORIES
    // ================================

    case 'list_categories':
        listCategories();
        break;

    case 'add_category':
        addCategory();
        break;

    case 'update_category':
        updateCategory();
        break;

    case 'delete_category':
        deleteCategory();
        break;

    // ================================
    // GESTION DES FOURNISSEURS
    // ================================

    case 'list_providers':
        listProviders();
        break;

    case 'add_provider':
        addProvider();
        break;

    case 'update_provider':
        updateProvider();
        break;

    case 'delete_provider':
        deleteProvider();
        break;

    // ================================
    // STATISTIQUES
    // ================================

    case 'get_statistics':
        getStatistics();
        break;

    case 'get_out_of_stock':
        getOutOfStockCount();
        break;

    // ================================
    // GESTION DES UTILISATEURS
    // ================================

    case 'get_user':
        getUser();
        break;

    case 'update_user':
        updateUser();
        break;

    default:
        echo json_encode(['error' => 'Action non reconnue']);
        http_response_code(400);
        break;
}

// Endpoint de test pour vérifier que l'API fonctionne (http://localhost/pharmacy_api/api.php?action=test)
if ($_POST['action'] == 'test' || $_GET['action'] == 'test') {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => "success",
        "message" => "API is working!"
    ]);
    exit();
}

// ================================
// FONCTIONS D'AUTHENTIFICATION
// ================================

/**
 * Fonction de connexion utilisateur
 * Vérifie les identifiants et retourne les informations utilisateur
 */
function login()
{
    global $pdo;

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'Email et mot de passe requis']);
        return;
    }

    try {
        // Rechercher l'utilisateur par email ou username
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['password'] === $password) {
            // Connexion réussie
            echo json_encode([
                'status' => 'success',
                'id' => (int)$user['id'],
                'full_name' => $user['full_name'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role'],
                'phone' => $user['phone'],
                'city' => $user['city']
            ]);
        } else {
            // Identifiants incorrects
            echo json_encode(['status' => 'error', 'message' => 'Identifiants incorrects']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la connexion']);
    }
}

// ================================
// FONCTIONS POUR LES MÉDICAMENTS
// ================================

/**
 * Lister tous les médicaments avec leurs informations complètes
 */
function listAllMedicines()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category, p.name as provider 
            FROM medicines m 
            LEFT JOIN categories c ON m.category_id = c.id 
            LEFT JOIN providers p ON m.provider_id = p.id 
            ORDER BY m.name
        ");
        $stmt->execute();
        $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($medicines);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du chargement des médicaments']);
        http_response_code(500);
    }
}

/**
 * Lister les médicaments par catégorie
 */
function listMedicinesByCategory()
{
    global $pdo;

    $categoryId = $_POST['category_id'] ?? '';

    if (empty($categoryId)) {
        echo json_encode(['error' => 'ID de catégorie requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category, p.name as provider 
            FROM medicines m 
            LEFT JOIN categories c ON m.category_id = c.id 
            LEFT JOIN providers p ON m.provider_id = p.id 
            WHERE m.category_id = ? 
            ORDER BY m.name
        ");
        $stmt->execute([$categoryId]);
        $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($medicines);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du chargement des médicaments']);
        http_response_code(500);
    }
}

/**
 * Lister les médicaments en rupture de stock (stock <= 1)
 */
function listOutOfStockMedicines()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category, p.name as provider 
            FROM medicines m 
            LEFT JOIN categories c ON m.category_id = c.id 
            LEFT JOIN providers p ON m.provider_id = p.id 
            WHERE m.stock <= 1 
            ORDER BY m.stock ASC, m.name
        ");
        $stmt->execute();
        $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($medicines);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du chargement des médicaments en rupture']);
        http_response_code(500);
    }
}

/**
 * Ajouter un nouveau médicament
 */
function addMedicine()
{
    global $pdo;

    $name = $_POST['name'] ?? '';
    $categoryId = $_POST['category_id'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $price = $_POST['price'] ?? 0;
    $providerId = $_POST['provider_id'] ?? '';
    $image = $_POST['image'] ?? 'assets/images/pills.png';

    if (empty($name) || empty($categoryId) || empty($providerId)) {
        echo json_encode(['success' => false, 'message' => 'Nom, catégorie et fournisseur requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO medicines (name, category_id, stock, price, image, provider_id) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $categoryId, $stock, $price, $image, $providerId]);

        echo json_encode(['success' => true, 'message' => 'Médicament ajouté avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout du médicament']);
    }
}

/**
 * Mettre à jour un médicament existant
 */
function updateMedicine()
{
    global $pdo;

    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $categoryId = $_POST['category_id'] ?? '';
    $stock = $_POST['stock'] ?? 0;
    $price = $_POST['price'] ?? 0;
    $providerId = $_POST['provider_id'] ?? '';
    $image = $_POST['image'] ?? 'assets/images/pills.png';

    if (empty($id) || empty($name) || empty($categoryId) || empty($providerId)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("
            UPDATE medicines 
            SET name = ?, category_id = ?, stock = ?, price = ?, image = ?, provider_id = ? 
            WHERE id = ?
        ");
        $stmt->execute([$name, $categoryId, $stock, $price, $image, $providerId, $id]);

        echo json_encode(['success' => true, 'message' => 'Médicament mis à jour avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
    }
}

/**
 * Supprimer un médicament
 */
function deleteMedicine()
{
    global $pdo;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID du médicament requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM medicines WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['success' => true, 'message' => 'Médicament supprimé avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
}

// ================================
// FONCTIONS POUR LES CATÉGORIES
// ================================

/**
 * Lister toutes les catégories
 */
function listCategories()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM categories ORDER BY name");
        $stmt->execute();
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($categories);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du chargement des catégories']);
        http_response_code(500);
    }
}

/**
 * Ajouter une nouvelle catégorie
 */
function addCategory()
{
    global $pdo;

    $name = $_POST['name'] ?? '';
    $icon = $_POST['icon'] ?? 'category';
    $color = $_POST['color'] ?? 'grey';

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Nom de la catégorie requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO categories (name, icon, color) VALUES (?, ?, ?)");
        $stmt->execute([$name, $icon, $color]);

        echo json_encode(['success' => true, 'message' => 'Catégorie ajoutée avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout de la catégorie']);
    }
}

/**
 * Mettre à jour une catégorie
 */
function updateCategory()
{
    global $pdo;

    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $icon = $_POST['icon'] ?? '';
    $color = $_POST['color'] ?? '';

    if (empty($id) || empty($name)) {
        echo json_encode(['success' => false, 'message' => 'ID et nom de la catégorie requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, icon = ?, color = ? WHERE id = ?");
        $stmt->execute([$name, $icon, $color, $id]);

        echo json_encode(['success' => true, 'message' => 'Catégorie mise à jour avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
    }
}

/**
 * Supprimer une catégorie (uniquement si aucun médicament ne l'utilise)
 */
function deleteCategory()
{
    global $pdo;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID de la catégorie requis']);
        return;
    }

    try {
        // Vérifier si des médicaments utilisent cette catégorie
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicines WHERE category_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            echo json_encode(['success' => false, 'message' => 'Impossible de supprimer: des médicaments utilisent cette catégorie']);
            return;
        }

        // Supprimer la catégorie
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['success' => true, 'message' => 'Catégorie supprimée avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
}

// ================================
// FONCTIONS POUR LES FOURNISSEURS
// ================================

/**
 * Lister tous les fournisseurs
 */
function listProviders()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM providers ORDER BY name");
        $stmt->execute();
        $providers = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($providers);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du chargement des fournisseurs']);
        http_response_code(500);
    }
}

/**
 * Ajouter un nouveau fournisseur
 */
function addProvider()
{
    global $pdo;

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $city = $_POST['city'] ?? '';

    if (empty($name) || empty($email) || empty($phone) || empty($city)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO providers (name, email, phone, city) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $city]);

        echo json_encode(['success' => true, 'message' => 'Fournisseur ajouté avec succès']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Contrainte d'unicité violée
            echo json_encode(['success' => false, 'message' => 'Cet email existe déjà']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout du fournisseur']);
        }
    }
}

/**
 * Mettre à jour un fournisseur
 */
function updateProvider()
{
    global $pdo;

    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $city = $_POST['city'] ?? '';

    if (empty($id) || empty($name) || empty($email) || empty($phone) || empty($city)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("UPDATE providers SET name = ?, email = ?, phone = ?, city = ? WHERE id = ?");
        $stmt->execute([$name, $email, $phone, $city, $id]);

        echo json_encode(['success' => true, 'message' => 'Fournisseur mis à jour avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
    }
}

/**
 * Supprimer un fournisseur (uniquement si aucun médicament ne l'utilise)
 */
function deleteProvider()
{
    global $pdo;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID du fournisseur requis']);
        return;
    }

    try {
        // Vérifier si des médicaments utilisent ce fournisseur
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicines WHERE provider_id = ?");
        $stmt->execute([$id]);
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        if ($count > 0) {
            echo json_encode(['success' => false, 'message' => 'Impossible de supprimer: des médicaments sont liés à ce fournisseur']);
            return;
        }

        // Supprimer le fournisseur
        $stmt = $pdo->prepare("DELETE FROM providers WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['success' => true, 'message' => 'Fournisseur supprimé avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
    }
}

// ================================
// FONCTIONS DE STATISTIQUES
// ================================

/**
 * Obtenir les statistiques générales
 */
function getStatistics()
{
    global $pdo;

    try {
        // Nombre total de médicaments
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM medicines");
        $stmt->execute();
        $totalMedicines = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

        // Fournisseur avec le plus de médicaments (fournisseur fidèle)
        $stmt = $pdo->prepare("
            SELECT p.name, COUNT(m.id) as medicine_count 
            FROM providers p 
            LEFT JOIN medicines m ON p.id = m.provider_id 
            GROUP BY p.id, p.name 
            ORDER BY medicine_count DESC 
            LIMIT 1
        ");
        $stmt->execute();
        $loyalProvider = $stmt->fetch(PDO::FETCH_ASSOC);
        $loyalProviderName = $loyalProvider ? $loyalProvider['name'] : 'Aucun';

        // Médicament le plus cher
        $stmt = $pdo->prepare("SELECT name FROM medicines ORDER BY price DESC LIMIT 1");
        $stmt->execute();
        $expensiveMedicine = $stmt->fetch(PDO::FETCH_ASSOC);
        $mostExpensiveMedicine = $expensiveMedicine ? $expensiveMedicine['name'] : 'Aucun';

        echo json_encode([
            'total_medicines' => (int)$totalMedicines,
            'loyal_provider' => $loyalProviderName,
            'most_expensive_medicine' => $mostExpensiveMedicine
        ]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du calcul des statistiques']);
        http_response_code(500);
    }
}

/**
 * Obtenir le nombre de médicaments en rupture de stock
 */
function getOutOfStockCount()
{
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM medicines WHERE stock <= 1");
        $stmt->execute();
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        echo json_encode(['out_of_stock_count' => (int)$count]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Erreur lors du calcul des ruptures de stock']);
        http_response_code(500);
    }
}

// ================================
// FONCTIONS POUR LES UTILISATEURS
// ================================

/**
 * Obtenir les informations d'un utilisateur par son ID
 */
function getUser()
{
    global $pdo;

    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode(['success' => false, 'message' => 'ID utilisateur requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode([
                'success' => true,
                'user' => [
                    'id' => (int)$user['id'],
                    'full_name' => $user['full_name'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'phone' => $user['phone'],
                    'city' => $user['city'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des données utilisateur']);
    }
}

/**
 * Mettre à jour les informations d'un utilisateur
 */
function updateUser()
{
    global $pdo;

    $id = $_POST['id'] ?? '';
    $fullName = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $city = $_POST['city'] ?? '';

    if (empty($id) || empty($fullName) || empty($email) || empty($phone) || empty($city)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
        return;
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, city = ? WHERE id = ?");
        $stmt->execute([$fullName, $email, $phone, $city, $id]);

        // Vérifier si des lignes ont été affectées
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Profil mis à jour avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Aucune modification effectuée']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour du profil: ' . $e->getMessage()]);
    }
}
