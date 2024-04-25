<?php

namespace huqis\executor;

use huqis\exception\RuntimeTemplateException;

/**
 * Template executor through the eval function
 */
class EvalTemplateExecutor extends AbstractTemplateExecutor {

    /**
     * Loads the compiled code of the template
     * @param string $code Compiled template code
     * @param string $runtimeId Id of the compiled template function
     */
    protected function loadCode(string $code, string $runtimeId): void {
        $result = eval($code);
        if ($result !== false) {
            return;
        }

        $error = error_get_last();

        throw new RuntimeTemplateException($error['message'] . ' on line ' . $error['line']);
    }

}
