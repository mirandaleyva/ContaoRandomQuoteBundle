<?php

declare(strict_types=1);

/*
Paleta modulo "random_quote"

{title_legend}   → nombre, headline, type
{config_legend}  → nuestro campo propio (texto de la cita)
{template_legend}→ plantilla
{expert_legend}  → opciones avanzadas
*/

$GLOBALS['TL_DCA']['tl_module']['palettes']['random_quote']
  = '{title_legend},name,headline,type;{config_legend},random_quote_text;{template_legend},customTpl;{expert_legend:hide},cssID';

// Campo propio: random_quote_text
$GLOBALS['TL_DCA']['tl_module']['fields']['random_quote_text'] = [
  // Etiqueta se toma de languages: $GLOABALS ['TL_LANG']['tl_module']['random_quote_text']
  'label'     => &$GLOBALS['TL_LANG']['tl_module']['random_quote_text'],
    'exclude'   => true,
    'inputType' => 'textarea',
    'eval'      => [
        'tl_class'  => 'clr',
        'rte'       => 'none',
        'allowHtml' => false,
    ],
    'sql'       => 'text NULL',
];