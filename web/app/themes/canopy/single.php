<?php

/**
 * @package canopy
 */

use Timber\Timber;

$context = Timber::context();
$post = $context['post'] ?? null;
$context['terms'] = $post instanceof \Timber\Post ? $post->terms('category') : [];
Timber::render('templates/single.twig', $context);
