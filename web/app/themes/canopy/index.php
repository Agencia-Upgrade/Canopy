<?php

/**
 * Fallback, and the posts page when a static front is set.
 *
 * @package canopy
 */

use Timber\Timber;

$context = Timber::context();
Timber::render('templates/index.twig', $context);
