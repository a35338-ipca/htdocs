<?php
require_once __DIR__ . '/../../includes/auth.php';
requirePerfil(['admin']);
$db = getDB();

$counts = [];
foreach(['aluno','funcionario','gestor','admin'] as $p) {
    $st = $db->prepare('SELECT COUNT(*) FROM utilizadores WHERE perfil=? AND ativo=1'); $st->execute([$p]); $counts[$p] = $st->fetchColumn();
}
$nTotal   = $db->query('SELECT COUNT(*) FROM utilizadores')->fetchColumn();
$nCursos  = $db->query('SELECT COUNT(*) FROM cursos WHERE ativo=1')->fetchColumn();
$nMats    = $db->query('SELECT COUNT(*) FROM matriculas WHERE estado="pendente"')->fetchColumn();
$nFichas  = $db->query('SELECT COUNT(*) FROM fichas_aluno WHERE estado="submetida"')->fetchColumn();

$pageTitle = 'Dashboard — Administração';
include __DIR__ . '/../../includes/header.php';
?>
<div class="stats">
  <div class="stat"><div class="stat-n"><?= $nTotal ?></div><div class="stat-l">Total Utilizadores</div></div>
  <div class="stat"><div class="stat-n"><?= $counts['aluno'] ?></div><div class="stat-l">Alunos</div></div>
  <div class="stat"><div class="stat-n"><?= $counts['funcionario'] ?></div><div class="stat-l">Funcionários</div></div>
  <div class="stat"><div class="stat-n"><?= $counts['gestor'] ?></div><div class="stat-l">Gestores</div></div>
  <div class="stat"><div class="stat-n"><?= $nCursos ?></div><div class="stat-l">Cursos Ativos</div></div>
  <div class="stat"><div class="stat-n" style="color:#d97706"><?= $nMats ?></div><div class="stat-l">Matrículas Pendentes</div></div>
  <div class="stat"><div class="stat-n" style="color:#d97706"><?= $nFichas ?></div><div class="stat-l">Fichas Pendentes</div></div>
</div>

<?php if($nMats>0 || $nFichas>0): ?>
<div class="alert a-wa">⚠️ Há pendências no sistema: <?= $nMats ?> matrícula(s) e <?= $nFichas ?> ficha(s) por tratar.</div>
<?php endif; ?>

<div class="card">
  <div class="card-hd">🚀 Ações de Administração</div>
  <div style="display:flex;gap:.75rem;flex-wrap:wrap">
    <a href="<?= SITE_URL ?>/pages/admin/utilizadores.php"        class="btn bp">👥 Gerir Utilizadores</a>
    <a href="<?= SITE_URL ?>/pages/gestor/cursos.php"             class="btn bp">🎓 Cursos</a>
    <a href="<?= SITE_URL ?>/pages/gestor/ucs.php"                class="btn bp">📚 UCs</a>
    <a href="<?= SITE_URL ?>/pages/gestor/plano.php"              class="btn bp">🗂 Plano Estudos</a>
    <a href="<?= SITE_URL ?>/pages/gestor/fichas.php"             class="btn bs">👤 Fichas Aluno</a>
    <a href="<?= SITE_URL ?>/pages/funcionario/matriculas.php"    class="btn bs">📝 Matrículas</a>
    <a href="<?= SITE_URL ?>/pages/funcionario/pautas.php"        class="btn bn">📊 Pautas</a>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
