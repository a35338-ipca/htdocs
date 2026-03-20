<?php
require_once __DIR__ . '/../../includes/auth.php';
requirePerfil(['aluno']);
$db  = getDB();
$uid = uid();

$ficha = $db->prepare('SELECT estado FROM fichas_aluno WHERE utilizador_id=? LIMIT 1');
$ficha->execute([$uid]); $ficha = $ficha->fetch();

$mats = $db->prepare('SELECT COUNT(*) FROM matriculas WHERE utilizador_id=?');
$mats->execute([$uid]); $nMats = $mats->fetchColumn();

$notas = $db->prepare('SELECT COUNT(*) FROM notas WHERE utilizador_id=?');
$notas->execute([$uid]); $nNotas = $notas->fetchColumn();

$ultMats = $db->prepare('SELECT m.*,c.nome as curso FROM matriculas m JOIN cursos c ON m.curso_id=c.id WHERE m.utilizador_id=? ORDER BY m.criado_em DESC LIMIT 5');
$ultMats->execute([$uid]); $ultMats = $ultMats->fetchAll();

$ultNotas = $db->prepare('SELECT n.*,uc.nome as uc,p.ano_letivo,p.epoca FROM notas n JOIN pautas p ON n.pauta_id=p.id JOIN unidades_curriculares uc ON p.uc_id=uc.id WHERE n.utilizador_id=? ORDER BY n.registado_em DESC LIMIT 5');
$ultNotas->execute([$uid]); $ultNotas = $ultNotas->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/../../includes/header.php';
?>
<div style="margin-bottom:1.5rem">
  <h2 style="font-size:1.4rem;font-weight:800;color:#0f172a">Olá, <?= e(explode(' ',nomeUser())[0]) ?>! 👋</h2>
  <p style="color:#64748b;margin-top:.25rem">Bem-vindo ao seu painel pessoal</p>
</div>

<div class="stats">
  <div class="stat">
    <div class="stat-n"><?= $ficha ? badgeEstado($ficha['estado']) : '—' ?></div>
    <div class="stat-l">Estado da Ficha</div>
  </div>
  <div class="stat">
    <div class="stat-n"><?= $nMats ?></div>
    <div class="stat-l">Matrículas</div>
  </div>
  <div class="stat">
    <div class="stat-n"><?= $nNotas ?></div>
    <div class="stat-l">Notas Lançadas</div>
  </div>
</div>

<?php if (!$ficha): ?>
<div class="alert a-wa">⚠️ Ainda não tem ficha de aluno. <a href="<?= SITE_URL ?>/pages/aluno/ficha.php" style="font-weight:700">Preencher ficha →</a></div>
<?php elseif ($ficha['estado']==='rejeitada'): ?>
<div class="alert a-er">❌ A sua ficha foi rejeitada. <a href="<?= SITE_URL ?>/pages/aluno/ficha.php" style="font-weight:700">Ver detalhes →</a></div>
<?php endif; ?>

<div class="g2">
<div class="card">
  <div class="card-hd">📝 Últimas Matrículas</div>
  <?php if ($ultMats): ?>
  <div class="tbl-wrap"><table>
    <tr><th>Curso</th><th>Ano Letivo</th><th>Estado</th></tr>
    <?php foreach($ultMats as $m): ?>
    <tr><td><?= e($m['curso']) ?></td><td><?= e($m['ano_letivo']) ?></td><td><?= badgeEstado($m['estado']) ?></td></tr>
    <?php endforeach; ?>
  </table></div>
  <?php else: ?><p class="empty">Sem matrículas. <a href="<?= SITE_URL ?>/pages/aluno/matricula.php">Pedir matrícula →</a></p><?php endif; ?>
</div>
<div class="card">
  <div class="card-hd">📊 Últimas Notas</div>
  <?php if ($ultNotas): ?>
  <div class="tbl-wrap"><table>
    <tr><th>Unidade Curricular</th><th>Época</th><th>Nota</th></tr>
    <?php foreach($ultNotas as $n): ?>
    <tr>
      <td><?= e($n['uc']) ?></td>
      <td><?= e($n['epoca']) ?></td>
      <td><strong style="color:<?= ($n['nota_final']>=10?'#16a34a':'#dc2626') ?>"><?= $n['nota_final'] !== null ? number_format($n['nota_final'],1) : '—' ?></strong></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <?php else: ?><p class="empty">Sem notas ainda.</p><?php endif; ?>
</div>
</div>

<div class="card">
  <div class="card-hd">🚀 Ações Rápidas</div>
  <div style="display:flex;gap:.75rem;flex-wrap:wrap">
    <a href="<?= SITE_URL ?>/pages/aluno/ficha.php"     class="btn bp">📋 Minha Ficha</a>
    <a href="<?= SITE_URL ?>/pages/aluno/matricula.php" class="btn bs">📝 Pedir Matrícula</a>
    <a href="<?= SITE_URL ?>/pages/aluno/notas.php"     class="btn bn">📊 Ver Notas</a>
  </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
