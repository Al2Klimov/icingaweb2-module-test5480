<?php

// SPDX-FileCopyrightText: 2026 Icinga GmbH <https://icinga.com>
// SPDX-License-Identifier: GPL-3.0-or-later

namespace Icinga\Module\Test5480\Forms;

use Icinga\Web\Form\ConfigSectionForm;

/**
 * Full-featured ConfigSectionForm: create, rename, and delete are all enabled.
 *
 * Manages sections in profiles.ini. Each section is one user profile.
 */
class ProfileForm extends ConfigSectionForm
{
    protected function assemble(): void
    {
        $this->addSectionNameElement(['label' => $this->translate('Profile Name')]);

        $this->addElement('text', 'display_name', [
            'label' => $this->translate('Display Name'),
        ]);

        $this->addElement('text', 'timezone', [
            'label'       => $this->translate('Timezone'),
            'description' => $this->translate('IANA timezone identifier, e.g. Europe/Berlin'),
        ]);

        $this->addElement('select', 'language', [
            'label'   => $this->translate('Language'),
            'options' => [
                ''   => $this->translate('Default'),
                'en' => 'English',
                'de' => 'Deutsch',
                'fr' => 'Français',
            ],
        ]);

        $this->addButtonElements();
    }
}
