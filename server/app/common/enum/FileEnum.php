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

namespace app\common\enum;


class FileEnum
{
    // 图片类型
    const IMAGE_TYPE = 10;  // 图片类型
    const VIDEO_TYPE = 20;  // 视频类型
    const FILE_TYPE = 30;  // 文件类型


    // 图片来源
    const SOURCE_ADMIN = 0;  // 后台
    const SOURCE_USER = 1;   // 用户


}
