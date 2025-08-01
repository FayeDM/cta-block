<?php
// This file is generated. Do not modify it manually.
return array(
	'cta-block' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/cta-block',
		'title' => 'CTA Block',
		'category' => 'widgets',
		'icon' => 'megaphone',
		'description' => 'Call To Action Block',
		'supports' => array(
			'html' => false
		),
		'attributes' => array(
			'headline' => array(
				'type' => 'string',
				'default' => 'Your H2 Headline Here'
			),
			'subhead' => array(
				'type' => 'string',
				'default' => 'Content to support your headline.'
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => 'Read More'
			),
			'buttonUrl' => array(
				'type' => 'string',
				'default' => '#'
			),
			'screenReaderText' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'textdomain' => 'cta-block',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	)
);
