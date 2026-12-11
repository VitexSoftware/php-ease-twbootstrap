<?php

declare(strict_types=1);

/**
 * This file is part of the EaseTWBootstrap3 package
 *
 * https://github.com/VitexSoftware/php-ease-twbootstrap
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Ease\TWB;

class Form extends \Ease\Html\Form
{
    /**
     * Bootstrap3 Form.
     *
     * @param string $properties   Several tag properties. Default method is POST
     * @param mixed  $formContents prvky uvnitř formuláře
     */
    public function __construct($properties = [], $formContents = null)
    {
        if (!\is_array($properties)) {
            $properties = ['name' => $properties];
        }

        $properties['role'] = 'form';
        parent::__construct($properties, $formContents);
        $this->addTagClass('form-horizontal');
    }

    /**
     * Vloží prvek do formuláře.
     *
     * @param mixed  $input       Vstupní prvek
     * @param string $caption     Popisek
     * @param string $placeholder předvysvětlující text
     * @param string $helptext    Dodatečná nápověda
     */
    public function addInput(
        $input,
        $caption = null,
        $placeholder = null,
        $helptext = null,
    ) {
        return $this->addItem(new FormGroup(
            $caption,
            $input,
            $placeholder,
            $helptext,
        ));
    }

    /**
     * Vloží další element do formuláře a upraví mu css.
     *
     * @param mixed  $pageItem     hodnota nebo EaseObjekt s metodou draw()
     * @param string $pageItemName Pod tímto jménem je objekt vkládán do stromu
     *
     * @return pointer Odkaz na vložený objekt
     */
    public function &addItem($pageItem, $pageItemName = null)
    {
        if (\is_object($pageItem) && method_exists($pageItem, 'setTagClass')) {
            if (strtolower($pageItem->getTagType()) === 'select') {
                $pageItem->setTagClass(trim(str_replace(
                    'form_control',
                    '',
                    $pageItem->getTagClass().' form-control',
                )));
            }
        }

        $added = parent::addItem($pageItem, $pageItemName);

        return $added;
    }
}
