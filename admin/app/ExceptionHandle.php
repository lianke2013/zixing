<?php
namespace app;

use think\exception\Handle;
use think\facade\View;
use think\Response;

class ExceptionHandle extends Handle
{
    /**
     * Render an exception into an HTTP response.
     *
     * @access public
     * @param \think\Request   $request
     * @param \Throwable $e
     * @return Response
     */
    public function render($request, \Throwable $e): Response
    {
        // 其他异常处理逻辑
        return parent::render($request, $e);
    }

    /**
     * 修复htmlentities函数处理null值的问题
     * 
     * @param mixed $content
     * @return string
     */
    protected function convertToString($content): string
    {
        if (is_null($content)) {
            return '';
        }
        
        if (is_object($content) && method_exists($content, '__toString')) {
            return (string) $content;
        }
        
        return (string) $content;
    }

    /**
     * 渲染异常内容
     * 
     * @param mixed $exception
     * @return string
     */
    protected function renderExceptionContent($exception): string
    {
        // 在开发环境中显示详细错误信息
        if (app()->isDebug()) {
            // 使用自定义的异常模板
            return $this->renderExceptionWithTemplate($exception);
        }
        
        // 生产环境返回简单错误信息
        return $this->renderExceptionWithJson($exception);
    }

    /**
     * 使用模板渲染异常信息
     * 
     * @param mixed $exception
     * @return string
     */
    protected function renderExceptionWithTemplate($exception): string
    {
        // 获取异常信息
        $data = [
            'code'    => $exception->getCode(),
            'message' => $this->convertToString($exception->getMessage()),
            'file'    => $exception->getFile(),
            'line'    => $exception->getLine(),
            'trace'   => $exception->getTraceAsString(),
        ];

        // 尝试使用ThinkPHP默认模板
        try {
            $template = dirname(__DIR__) . '/vendor/topthink/framework/src/tpl/think_exception.tpl';
            if (file_exists($template)) {
                ob_start();
                extract($data);
                include $template;
                return ob_get_clean();
            }
        } catch (\Exception $e) {
            // 如果模板渲染失败，返回简单错误信息
        }

        // 如果模板不可用，返回简单格式
        return sprintf(
            "<!DOCTYPE html><html><head><meta charset='utf-8'><title>系统错误</title></head><body><h1>系统错误</h1><p>%s</p></body></html>",
            htmlspecialchars($this->convertToString($exception->getMessage()))
        );
    }

    /**
     * 以JSON格式渲染异常信息
     * 
     * @param mixed $exception
     * @return string
     */
    protected function renderExceptionWithJson($exception): string
    {
        $result = [
            'code' => 500,
            'msg'  => '系统错误',
            'data' => [],
        ];

        // AJAX请求或API请求返回JSON
        if (request()->isAjax() || request()->header('Accept') == 'application/json') {
            return json($result)->getContent();
        }

        // 普通请求返回简单HTML页面
        return sprintf(
            "<!DOCTYPE html><html><head><meta charset='utf-8'><title>系统错误</title></head><body><h1>系统错误</h1><p>%s</p></body></html>",
            htmlspecialchars($this->convertToString($exception->getMessage()))
        );
    }
}