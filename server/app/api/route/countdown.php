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

use think\facade\Route;

// 倒计时相关路由
Route::group('countdown', function() {
    // 倒计时管理
    Route::group('/', function() {
        // 获取倒计时列表
        Route::get('lists', 'api/countdown/Countdown/lists');
        
        // 获取倒计时详情
        Route::get('detail', 'api/countdown/Countdown/detail');
        
        // 创建倒计时
        Route::post('create', 'api/countdown/Countdown/create');
        
        // 更新倒计时
        Route::post('update', 'api/countdown/Countdown/update');
        
        // 删除倒计时
        Route::post('delete', 'api/countdown/Countdown/delete');
        
        // 关注/取消关注倒计时
        Route::post('follow', 'api/countdown/Countdown/follow');
        
        // 获取用户关注的倒计时列表
        Route::get('followedList', 'api/countdown/Countdown/followedList');
        
        // 获取用户创建的倒计时列表
        Route::get('createdList', 'api/countdown/Countdown/createdList');
    });
    
    // 名人名言管理
    Route::group('celebrity-quote', function() {
        // 获取随机名人名言
        Route::get('random', 'api/countdown/CelebrityQuote/random');
        
        // 获取名人名言列表
        Route::get('lists', 'api/countdown/CelebrityQuote/lists');
    });
});