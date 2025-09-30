<?php
/**
 * PHP内置服务器启动脚本
 * 用于开发和测试环境
 */

echo "🚀 启动PHP项目开发服务器...\n\n";

// 检查PHP版本
if (version_compare(PHP_VERSION, '8.0.0', '<')) {
    echo "❌ 错误: 需要PHP 8.0或更高版本，当前版本: " . PHP_VERSION . "\n";
    exit(1);
}

echo "✅ PHP版本检查通过: " . PHP_VERSION . "\n";

// 检查必要的PHP扩展
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    echo "❌ 错误: 缺少必要的PHP扩展: " . implode(', ', $missing_extensions) . "\n";
    echo "请安装这些扩展后重试。\n";
    exit(1);
}

echo "✅ PHP扩展检查通过\n";

// 检查文件结构
$required_files = [
    'index.php',
    'classes/Database.php',
    'classes/User.php',
    'templates/layout.php',
    'assets/css/style.css',
    'assets/js/app.js'
];

$missing_files = [];
foreach ($required_files as $file) {
    if (!file_exists($file)) {
        $missing_files[] = $file;
    }
}

if (!empty($missing_files)) {
    echo "❌ 错误: 缺少必要的文件: " . implode(', ', $missing_files) . "\n";
    exit(1);
}

echo "✅ 文件结构检查通过\n";

// 获取当前目录
$current_dir = __DIR__;
$host = '127.0.0.1';
$port = 8000;

echo "\n📁 项目目录: $current_dir\n";
echo "🌐 服务器地址: http://$host:$port\n";
echo "📖 文档地址: http://$host:$port/README.md\n\n";

echo "🎯 可用页面:\n";
echo "   - 首页: http://$host:$port/\n";
echo "   - 登录: http://$host:$port/login\n";
echo "   - 注册: http://$host:$port/register\n";
echo "   - 关于: http://$host:$port/about\n";
echo "   - 联系: http://$host:$port/contact\n\n";

echo "🔑 演示账号:\n";
echo "   邮箱: admin@example.com\n";
echo "   密码: password\n\n";

echo "💡 提示:\n";
echo "   - 按 Ctrl+C 停止服务器\n";
echo "   - 修改代码后刷新浏览器即可看到效果\n";
echo "   - 如需连接数据库，请先配置 classes/Database.php\n\n";

echo "🚀 启动服务器...\n";
echo "========================================\n";

// 启动PHP内置服务器
$command = sprintf(
    'php -S %s:%d -t %s',
    $host,
    $port,
    escapeshellarg($current_dir)
);

system($command);
