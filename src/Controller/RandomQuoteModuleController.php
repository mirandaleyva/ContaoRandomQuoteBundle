<?php

declare(strict_types=1);

namespace MirandaLeyva\ContaoRandomQuoteBundle\Controller;

use Contao\CoreBundle\Controller\FrontendModule\AbstractFrontendModuleController;
use Contao\CoreBundle\DependencyInjection\Attribute\AsFrontendModule;
use Contao\ModuleModel;
use Contao\Template;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

#[AsFrontendModule(
  type: 'random_quote',           // Nombre tecnico del Modulo (como se ve en Contao)
  category: 'miscellaneous',      // La categoria en la que aparece en el backend
  template: 'mod_random_quote'    // El nombre del template twig sin .html.twig
)]
class RandomQuoteModuleController extends AbstractFrontendModuleController
{
  // para renderizar el modulo con contao
  protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
  {
    // Elige el template de forma que permite sobreescribir via 'customTpl'
    //$template = new Template($this->getTemplateName($model));

    // Campos estandar de tl_model
    $template->headline = $model->headline;
    $template->cssID = $model->cssID;

    // Campo de tl_module random_quote_text
    $quote = (string) $model->random_quote_text;

    if ('' === trim($quote)) {
            // valor por defecto (if empty)
            $quote = 'Man reist nicht, um anzukommen, sondern um zu reisen.';
        }

    $template->quote = $quote;

    // Genera la respuesta HTTP final
    return $template->getResponse();
  }
}