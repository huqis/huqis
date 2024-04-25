<?php

namespace huqis\executor;

use huqis\TemplateContext;

/**
 * Interface for the executor of a compiled template
 */
interface TemplateExecutor {

    /**
     * Executes the provided compiled code
     * @param huqis\TemplateContext $context Runtime context of the template
     * @param string $code Compiled template code
     * @param string $runtimeId Id of the compiled template function
     */
    public function execute(TemplateContext $context, string $code, string $runtimeId): void;

}
