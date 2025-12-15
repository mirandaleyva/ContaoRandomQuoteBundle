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
    type: 'random_quote',
    category: 'miscellaneous',
    template: 'mod_random_quote'
)]
class RandomQuoteModuleController extends AbstractFrontendModuleController
{
    protected function getResponse(Template $template, ModuleModel $model, Request $request): Response
    {
        $template->headline = $model->headline;
        $template->cssID = $model->cssID;

        $quote = (string) $model->random_quote_text;

        if ('' === trim($quote)) {
            $quote = 'Man reist nicht, um anzukommen, sondern um zu reisen.';
        }

        $template->quote = $quote;

        return $template->getResponse();
    }
}
