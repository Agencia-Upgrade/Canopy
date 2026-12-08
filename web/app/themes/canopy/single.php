<?php

/**
 * @package canopy
 * @author  Agência Upgrade <contato@agenciaupgrade.com.br>
 * @link    https://agenciaupgrade.com.br
 */

use Timber\Timber;

$context = Timber::context();
$post = $context['post'] ?? null;
$context['terms'] = $post instanceof \Timber\Post ? $post->terms('category') : [];
Timber::render('templates/single.twig', $context);
