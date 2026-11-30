<?php
// SPDX-License-Identifier: GPL-2.0-only

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;

class action_plugin_anonymousauthors extends ActionPlugin
{
    public function register(EventHandler $controller): void
    {
        $controller->register_hook('COMMON_USER_LINK', 'BEFORE', $this, 'renderAuthorIdentifier');
    }

    public function renderAuthorIdentifier(Event $event): void
    {
        global $INPUT;

        if ($INPUT->server->str('REMOTE_USER') !== '') {
            return;
        }

        $identifier = $event->data['username'];
        if (!is_string($identifier) || $identifier === '') {
            return;
        }

        $label = $event->data['textonly'] ? $identifier : hsc($identifier);
        $event->data['name'] = $label;
        $event->data['userlink'] = $label;
        $event->preventDefault();
    }
}
