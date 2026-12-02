<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;

// Obtém o item de menu ativo atual
$app = Factory::getApplication();
$menu = $app->getMenu();
$active = $menu->getActive();

// Define o título da página baseado no menu (ou um fallback genérico se falhar)
$pageTitle = $active ? $active->title : 'ESAGU';
?>

<div class="esagu-hero-banner">
  <div class="esagu-hero-content">
    <span class="esagu-hero-tag">Escola Superior da AGU</span>
    <!-- Imprime o título dinamicamente -->
    <h1 class="esagu-hero-title"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
    
    <!-- Imprime o texto que você digitar dentro do módulo do Joomla como descrição -->
    <div class="esagu-hero-description">
        <?php echo $module->content; ?>
    </div>
  </div>
</div>