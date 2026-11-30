<?php
// SPDX-License-Identifier: GPL-2.0-only

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\EventHandler;

class action_plugin_anonymousauthors extends ActionPlugin
{
    private bool $footerFilterStarted = false;

    public function register(EventHandler $controller): void
    {
        $controller->register_hook('COMMON_USER_LINK', 'BEFORE', $this, 'hideAuthorLabel');
        $controller->register_hook('TPL_CONTENT_DISPLAY', 'AFTER', $this, 'filterPageFooter');
        $controller->register_hook('FEED_DATA_PROCESS', 'BEFORE', $this, 'hideFeedAuthors');
        $controller->register_hook('FEED_OPTS_POSTPROCESS', 'BEFORE', $this, 'separatePublicFeedCache');
    }

    public function hideAuthorLabel(Event $event): void
    {
        if (!$this->isAnonymous()) {
            return;
        }

        $event->data['name'] = '';
        $event->data['userlink'] = '';
        $event->preventDefault();
    }

    public function filterPageFooter(): void
    {
        global $conf;

        if (!$this->isAnonymous() || $conf['template'] !== 'dokuwiki' || $this->footerFilterStarted) {
            return;
        }

        // The stock template renders docInfo after TPL_CONTENT_DISPLAY, then flushes it.
        $this->footerFilterStarted = ob_start(static function (string $html): string {
            return preg_replace_callback(
                '~<div class="docInfo">(.*?)</div>~s',
                static function (array $footer): string {
                    preg_match('~<time\b[^>]*>[^<]*</time>~', $footer[1], $date);
                    return '<div class="docInfo">' . ($date[0] ?? '') . '</div>';
                },
                $html
            ) ?? $html;
        });
    }

    public function hideFeedAuthors(Event $event): void
    {
        if (!$this->isAnonymous()) {
            return;
        }

        foreach ($event->data['data'] as &$item) {
            if (is_array($item)) {
                unset($item['user']);
            }
        }
    }

    public function separatePublicFeedCache(Event $event): void
    {
        if ($this->isAnonymous()) {
            // Previously cached public feeds may still contain author identifiers.
            $event->data['opt']['cache_key'] .= ':anonymousauthors-hidden';
        }
    }

    private function isAnonymous(): bool
    {
        global $INPUT;

        return $INPUT->server->str('REMOTE_USER') === '';
    }
}
