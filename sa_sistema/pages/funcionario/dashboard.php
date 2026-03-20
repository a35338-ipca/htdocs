<?php
require_once __DIR__ . '/../../includes/auth.php';
requirePerfil(['funcionario','gestor','admin']);
$db = getDB();

$nPend  = $db->query('SELECT COUNT(*) FROM matriculas WHERE estado="pendente"')->fetchColumn();
$nAprov = $db->query('SELECT COUNT(*) FROM matriculas WHERE estado="aprovada"')->fetchColumn();
$nPautas= $db->query('SELECT COUNT(*) FROM pautas')->fetchColumn();
$nNotas = $db->query('SELECT COUNT(*) FROM notas WHERE nota_final IS NOT NULL')->fetchColumn();

$pendentes = $db->query('SELECT m.*,c.nome as curso,u.nome as aluno FROM matriculas m JOIN cursos c ON m.curso_id=c.id JOIN utilizadores u ON m.utilizador_id=u.id WHERE m.estado="pendente" ORDER BY m.criado_em ASC LIMIT 8')->fetchAll();

$pageTitle = 'Dashboard — Serviços Académicos';
include __DIR__ . '/../../includes/header.php';
?>
<div class="stats">
  <div class="stat"><div class="stat-n" style="color:#d97706"><?= $nPend ?></div><div class="stat-l">Matrículas Pendentes</div></div>
  <div class="stat"><div class="stat-n" style="color:#16a34a"><?= $nAprov ?></div><div class="stat-l">Matrículas Aprovadas</div></div>
  <div class="stat"><div class="stat-n"><?= $nPautas ?></div><div class="stat-l">Pautas Criadas</div></div>
  <div class="stat"><div class="stat-n"><?= $nNotas ?></div><div class="stat-l">Notas Lançadas</div></div>
</div>

<?php if($nPend > 0): ?>
<div class="alert a-wa">⚠️ Existem <strong><?= $nPend ?></strong> pedido(s) de matrícula pendente(s). <a href="<?= SITE_URL ?>/pages/funcionario/matriculas.php" style="font-weight:700">Tratar agora →</a></div>
<?php endif; ?>

<div class="card">
  <div class="card-hd">⏳ Matrículas Pendentes</div>
  <?php if($pendentes): ?>
  <div class="tbl-wrap"><table>
    <tr><th>Aluno</th><th>Curso</th><th>Ano Letivo</th><th>Submetido em</th><th>Ação</th></tr>
    <?php foreach($pendentes as $m): ?>
    <tr>
      <td><strong><?= e($m['aluno']) ?></strong></td>
      <td><?= e($m['curso']) ?></td>
      <td><?= e($m['ano_letivo']) ?></td>
      <td><?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></td>
      <td><a href="<?= SITE_URL ?>/pages/funcionario/matriculas.php?id=<?= $m['id'] ?>" class="btn bp bsm">Tratar</a></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php else: ?><p class="empty">Sem matrículas pendentes. ✅</p><?php endif; ?>
</div>

<div class="card">
  <div class="card-hd">🚀 Ações Rápidas</div>
  <div style="display:flex;gap:.75rem;flex-wrap:wrap">
    <a href="<?= SITE_URL ?>/pages/funcionario/matriculas.php" class="btn bp">📝 Gerir Matrículas</a>
    <a href="<?= SITE_URL ?>/pages/funcionario/pautas.php"    class="btn bs">📊 Gerir Pautas</a>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
