<?php
require_once __DIR__ . '/includes/auth.php';
$memberships = [];
$classes     = [];
$faqs        = [];

try {
    $db = open_gym_database();

    // $db->query(...) corre o SQL. fetchAll(PDO::FETCH_ASSOC) devolve TODAS as linhas
    // como lista; cada linha é um array com os nomes das colunas.
    $memberships = $db->query(
        'SELECT name, month_price, includes_class, includes_pt
         FROM Type_Membership
         ORDER BY month_price'
    )->fetchAll(PDO::FETCH_ASSOC);

    $classes = $db->query(
        'SELECT name, description, difficulty, duration
         FROM Class_type
         ORDER BY name'
    )->fetchAll(PDO::FETCH_ASSOC);

    $faqs = $db->query(
        'SELECT question, answer FROM Faq ORDER BY id_faq'
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (RuntimeException $exception) {
    // Se a BD falhar, a página abre na mesma (sem os dados) e o erro fica no log.
    error_log($exception->getMessage());
}

require __DIR__ . '/templates/header_tpl.php';
?>
<h1>Gym</h1>
<?php if (isset($_SESSION['success_message'])): ?>
    <div class="success-message" role="status">
        ✓ <?= htmlspecialchars($_SESSION['success_message']) ?>
    </div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>



<!-- Home page content goes here. --> 
<section class="hero-slider">

    <!-- Um botão de rádio escondido por imagem: guarda qual está ativa. -->
    <input type="radio" name="hero" id="slide1" checked>
    <input type="radio" name="hero" id="slide2">
    <input type="radio" name="hero" id="slide3">

    <!-- Imagem 1. As setas são <label>: clicar numa marca o rádio indicado em "for". -->
    <div class="slide">
        <img src="images/gym1.png" alt="Ginásio">
        <label for="slide3" class="arrow prev">&#10094;</label>
        <label for="slide2" class="arrow next">&#10095;</label>
    </div>

    <!-- Imagem 2 -->
    <div class="slide">
        <img src="images/gym2.jpg" alt="Ginásio">
        <label for="slide1" class="arrow prev">&#10094;</label>
        <label for="slide3" class="arrow next">&#10095;</label>
    </div>

    <!-- Imagem 3 -->
    <div class="slide">
        <img src="images/gym3.jpeg" alt="Ginásio">
        <label for="slide2" class="arrow prev">&#10094;</label>
        <label for="slide1" class="arrow next">&#10095;</label>
    </div>

</section>

<section id="memberships">
    <h2>Memberships</h2>
    <?php foreach ($memberships as $m): ?>
    <div class="card">
        <h3><?= $m['name'] ?></h3>
        <h4><?= $m['month_price'] ?> €/mês</h4>
    </div>
    <?php endforeach; ?>
</section>

<section id="classes">
    <h2>Classes</h2>
    <?php foreach ($classes as $c): ?>
    <div class="card">
        <h3><?= $c['name'] ?></h3>
        <h4><?= $c['description'] ?></h4>
        <h4><?= $c['difficulty'] ?></h4>
        <h4><?= $c['duration'] ?></h4>
    </div>
    <?php endforeach; ?>
</section>

<section id="faq"> ...perguntas... </section>



<?php 
require __DIR__ . '/templates/footer_tpl.php'; 
?>