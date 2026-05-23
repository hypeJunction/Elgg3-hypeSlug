<?php

return [
	'posts.slug.cache' => \DI\create(\Elgg\Cache\CompositeCache::class)
		->constructor(
			'slugs',
			\DI\get('config'),
			\Elgg\Cache\CompositeCache::CACHE_PERSISTENT | \Elgg\Cache\CompositeCache::CACHE_FILESYSTEM | \Elgg\Cache\CompositeCache::CACHE_RUNTIME
		),
	'posts.slug' => \DI\create(\hypeJunction\Slug\SlugService::class)
		->constructor(\DI\get('posts.slug.cache')),
];
