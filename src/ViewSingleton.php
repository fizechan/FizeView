<?php

namespace Fize\View;

/**
 * 视图单例
 */
class ViewSingleton
{

    /**
     * @var ViewHandler 模板引擎
     */
    protected static ViewHandler $view;

    /**
     * @var string 模板路径
     */
    protected static string $path;

    /**
     * 构造
     * @param string $handler 处理器
     * @param array  $config  参数配置
     */
    public function __construct(string $handler, array $config = [])
    {
        self::$view = ViewFactory::create($handler, $config);
    }

    /**
     * 获取底部引擎对象
     * @return mixed
     */
    public static function engine()
    {
        return self::$view->engine();
    }

    /**
     * 设置模板路径
     * @param string $path 模板路径
     */
    public static function path(string $path)
    {
        self::$path = $path;
    }

    /**
     * 变量赋值
     * @param string $name  变量名
     * @param mixed  $value 变量
     */
    public static function assign(string $name, $value)
    {
        self::$view->assign($name, $value);
    }

    /**
     * 同时赋值多个变量
     * @param array $assigns 变量数组
     */
    public static function assigns(array $assigns)
    {
        foreach ($assigns as $name => $value) {
            self::$view->assign($name, $value);
        }
    }

    /**
     * 将变量暴露到模板
     * @param mixed $value 变量
     */
    public static function see($value)
    {
        $vars = get_defined_vars();
        foreach ($vars as $name => $var) {
            if ($var === $value) {
                self::assign($name, $value);
                break;
            }
        }
    }

    /**
     * 返回渲染内容
     * @param array       $assigns 指定变量赋值
     * @param string|null $path    模板文件路径
     * @return string
     */
    public static function render(array $assigns = [], ?string $path = null): string
    {
        if ($path) {
            self::path($path);
        }
        return self::$view->render(self::$path, $assigns);
    }
}
