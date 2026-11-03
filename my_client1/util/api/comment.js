import request from "@/util/request"

export default {
    apiCommonAddComment(params) {// 发布评论（type=1：试题评论，type=2：文章评论，type=3：资源评论）
        return request.post("api/exam.comment/addComment", params)
    },
    apiCommonEditComment(params) {// 编辑评论
        return request.post("api/exam.comment/editComment", params)
    },
    apiCommonDeleteComment(params) {// 删除评论
        return request.post("api/exam.comment/deleteComment", params)
    },
    apiCommonCommentList(params) {// 获取评论列表
        return request.get("api/exam.comment/commentList", {
            params: params
        })
    },
    apiMyCommentList(params) {// 获取我的评论列表
        return request.get("api/exam.comment/myCommentList", {
            params: params
        })
    },
    apiCommentDetail(params) {// 获取评论详情
        return request.get("api/exam.comment/commentDetail", {
            params: params
        })
    },
    apiCommentLikeUsers(params) {// 获取评论点赞用户列表
        return request.get("api/exam.comment/commentLikeUsers", {
            params: params
        })
    },
    apiCommonAddLike(params) { // 评论点赞
        return request.post("api/exam.comment/addCommentLike", params)
    },
    apiCommonCancelLike(params) { // 评论取消点赞
        return request.post("api/exam.comment/cancelCommentLike", params)
    }
}