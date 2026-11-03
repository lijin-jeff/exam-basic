<?php
/**
 * This file is part of exam-basic.
 *
 * (c) exam-basic Contributors
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */
include "model.php";
include "YxEnv.php";

define('install', true);
define('INSTALL_ROOT', __DIR__);
define('TESTING_TABLE', 'config');

$step = $_GET['step'] ?? 1;

$installDir = "install";
$modelInstall = new installModel();

// Env设置
$yxEnv = new YxEnv();

// 检查是否有安装过
$envFilePath = $modelInstall->getAppRoot() . '/.env';
// 只认 install.lock 的话，手工配 .env 部署的站点会一直留着可覆盖数据库配置的向导：
// 因此 .env 已被写入内容（非安装流程刚 touch 出的空文件）同样视为已安装。
$envConfigured = is_file($envFilePath) && filesize($envFilePath) > 0;
if (($modelInstall->appIsInstalled() || $envConfigured) && in_array($step, [1, 2, 3, 4])) {
    die('系统已安装并配置，安装向导已禁用。确需重装请由运维手工清理 .env 与 config/install.lock');
}

// 加载Example文件
$yxEnv->load($modelInstall->getAppRoot() . '/.example.env');

//尝试生成.env
$yxEnv->makeEnv($modelInstall->getAppRoot() . '/.env');

$post = [
    'host' => $_POST['host'] ?? '127.0.0.1',
    'port' => $_POST['port'] ?? '3306',
    'user' => $_POST['user'] ?? 'root',
    'password' => $_POST['password'] ?? '',
    'name' => $_POST['name'] ?? 'exam_basic',
    'admin_user' => $_POST['admin_user'] ?? '',
    'admin_password' => $_POST['admin_password'] ?? '',
    'admin_confirm_password' => $_POST['admin_confirm_password'] ?? '',
    'prefix' => $_POST['prefix'] ?? 'la_',
    'import_test_data' => $_POST['import_test_data'] ?? 'off',
    'clear_db' => $_POST['clear_db'] ?? 'off',
];

$message = '';

// 检查数据库正确性
if ($step == 4) {
    $canNext = true;
    if (empty($post['prefix'])) {
        $canNext = false;
        $message = '数据表前缀不能为空';
    } elseif ($post['admin_user'] == '') {
        $canNext = false;
        $message = '请填写管理员用户名';
    } elseif (empty(trim($post['admin_password']))) {
        $canNext = false;
        $message = '管理员密码不能为空';
    } elseif ($post['admin_password'] != $post['admin_confirm_password']) {
        $canNext = false;
        $message = '两次密码不一致';
    } else {
        // 检查 数据库信息
        $result = $modelInstall->checkConfig($post['name'], $post);
        if ($result->result == 'fail') {
            $canNext = false;
            $message = $result->error;
        }

        // 导入测试数据
        if ($canNext == true && $post['import_test_data'] == 'on') {
            if (!$modelInstall->importDemoData()) {
                $canNext = false;
                $message = '导入测试数据错误';
            }
        }

        // 写配置文件
        if ($canNext) {
            $yxEnv->putEnv($envFilePath, $post);
            $modelInstall->mkLockFile();
        }

        // 恢复admin和index入口
        if ($canNext) {
            $modelInstall->restoreIndexLock();
        }
    }

    if (!$canNext)
        $step = 3;
}

// 取得安装成功的表
$successTables = $modelInstall->getSuccessTable();

$nextStep = $step + 1;
include __DIR__ . "/template/main.php";