<?php

namespace huqis\executor;

use huqis\TemplateContext;

/**
 * Abstract implementation for a executor of compiled templates
 */
abstract class AbstractTemplateExecutor implements TemplateExecutor {

    /**
     * History of loaded code indexed by runtimeId
     * @var array
     */
    private $loadedCode = [];

    /**
     * Executes the provided compiled code
     * @param huqis\TemplateContext $context Runtime context of the template
     * @param string $code Compiled template code
     * @param string $runtimeId Id of the compiled template function
     */
    public function execute(TemplateContext $context, string $code, string $runtimeId): void {
        if (!isset($this->loadedCode[$runtimeId])) {
            $this->loadCode($code, $runtimeId);

            $this->loadedCode[$runtimeId] = true;
        }

        $this->executeTemplateFunction($context, $runtimeId);
    }

    /**
     * Loads the compiled code of the template
     * @param string $code Compiled template code
     * @param string $runtimeId Id of the compiled template function
     */
    abstract protected function loadCode(string $code, string $runtimeId): void;

    /**
     * Executes the function of the compiled code
     * @param TemplateContext $context Runtime context of the template
     * @param string $runtimeId Id of the compiled template function
     */
    protected function executeTemplateFunction(TemplateContext $context, string $runtimeId): void {
        $template = 'huqisTemplate' . $runtimeId;

        $template = new $template();
        $template->render($context);
    }

}
