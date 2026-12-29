<?php

/**
 * Example config for the Queue Failure Handler module.
 *
 * Copy to your project's `config/queue-failure-handler.php` and adjust the rules.
 *
 * Each rule is either:
 *   - a callable: fn(\yii\queue\ExecEvent $event): bool
 *   - an array with optional 'jobClass' and 'message' keys; both must match if both are present.
 *     'message' is matched as a substring against $event->error->getMessage(),
 *     unless it starts with '/' in which case it's treated as a regex. Use 'messageContains'
 *     instead of 'message' to match a literal starting with '/'. Empty values are invalid.
 *     A 'jobClass'-only rule releases all failures of that class, including timeouts.
 *
 * On match, the queue row is released (deleted) and retry is suppressed.
 * Reporting to Flare is left to webhubworks/craft-flare's own listener on the same event.
 */

return [
    'rules' => [
        // Example for a custom job. Replace the class and messages with your own.
        // Formie 4's TriggerIntegration keeps provider errors in Diagnostics.
        // Matching its generic error or class alone would also delete retryable jobs.
        // [
        //     'jobClass' => \modules\jobs\SyncMailchimpSubscriber::class,
        //     'message' => '/\A(?:User Disabled|account has been deactivated)\z/i',
        // ],
    ],
];
