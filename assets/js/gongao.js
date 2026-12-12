
Vue.filter('truncate', function(value, length) {
    if (!value) return '';
    length = length || 20;
    if (value.length <= length) {
        return value;
    }
    return value.substring(0, length) + '...';
});

var vm = new Vue({
    el: "#gonggaolist",
    data: {
        notices: [],
        searchQuery: '',
        statusFilter: '',
        startTime: '',  // 开始时间
        endTime: '',    // 结束时间
        currentPage: 1,
        pageSize: 10,
        total: 0,
        addNoticeFormVisible: false,
        editMode: false,
        selectedNotices: [],
        newNoticeForm: {
            id: null,
            title: '',
            content: '',
            noticeType: 'agent', // 默认直属代理通知（非管理员用户）
            zhiding: '0',
            status: '1' // 默认启用
        },
        formRules: {
            title: [
                { required: true, message: '请输入公告标题', trigger: 'blur' }
            ],
            content: [
                { required: true, message: '请输入公告内容', trigger: 'blur' },
                { max: 1000, message: '内容不能超过1000字', trigger: 'blur' }
            ]
        }
    },
    methods: {
        handleSelectionChange(selection) {
            this.selectedNotices = selection.map(row => row.id);
        },
        showAddNoticeForm() {
            this.editMode = false;
            this.newNoticeForm = { id: null, title: '', content: '', noticeType: 'agent', zhiding: '0', status: '1' };
            this.addNoticeFormVisible = true;
        },
        editNotice(row) {
            this.editMode = true;
            this.newNoticeForm = {
                id: row.id,
                title: row.title,
                content: row.content,
                noticeType: row.notice_type || 'all', // 使用数据库字段名
                zhiding: row.zhiding,
                status: row.status
            };
            this.addNoticeFormVisible = true;
        },
        submitNotice() {
            this.$refs.noticeForm.validate((valid) => {
                if (!valid) return;
                
                // 确保非管理员用户的公告类型始终为 'agent'
                if (this.newNoticeForm.noticeType !== 'all' && this.newNoticeForm.noticeType !== 'agent') {
                    this.newNoticeForm.noticeType = 'agent';
                }
                
                const load = layer.load(2);
                const type = this.editMode ? 'edit' : 'add';
                this.$http.post("/apisub.php?act=gonggao", {
                    id: this.newNoticeForm.id,
                    title: this.newNoticeForm.title,
                    content: this.newNoticeForm.content,
                    noticeType: this.newNoticeForm.noticeType,
                    zhiding: this.newNoticeForm.zhiding,
                    status: this.newNoticeForm.status,
                    type: type
                }, { emulateJSON: true }).then(response => {
                    layer.close(load);
                    if (response.data.code == 1) {
                        this.addNoticeFormVisible = false;
                        this.get();
                        this.$message.success(`公告${type == 'add' ? '新增' : '修改'}成功`);
                    } else {
                        this.$message.error(response.data.msg || `公告${type == 'add' ? '新增' : '修改'}失败`);
                    }
                }).catch(error => {
                    console.error(error);
                    layer.close(load);
                    this.$message.error(`公告${type == 'add' ? '新增' : '修改'}失败`);
                });
            });
        },
        deleteNotice(id) {
            this.$http.post("/apisub.php?act=gonggaoshan", { id }, { emulateJSON: true }).then(response => {
                if (response.data.code == 1) {
                    this.get();
                    this.$message.success('删除成功');
                } else {
                    this.$message.error(response.data.msg || '删除失败');
                }
            }).catch(error => {
                console.error(error);
                this.$message.error('删除失败');
            });
        },
        handleSizeChange(val) {
            this.pageSize = val;
            this.get();
        },
        handleCurrentChange(val) {
            this.currentPage = val;
            this.get();
        },
        get() {
            // 构建时间范围字符串
            let addtime = '';
            if (this.startTime && this.endTime) {
                addtime = this.startTime + ',' + this.endTime;
            } else if (this.startTime) {
                addtime = this.startTime + ',';
            } else if (this.endTime) {
                addtime = ',' + this.endTime;
            }
            
            const data = {
                searchQuery: this.searchQuery,
                statusFilter: this.statusFilter,
                addtime: addtime,
                page: this.currentPage,
                limit: this.pageSize
            };
            this.$http.post("/apisub.php?act=gonggaolist", data, { emulateJSON: true }).then(response => {
                if (response.data.code == 1) {
                    this.notices = response.data.data;
                    this.total = parseInt(response.data.total);
                } else {
                    layer.msg(response.data.msg || '获取数据失败', { icon: 2 });
                }
            }).catch(error => {
                console.error(error);
                layer.msg('获取数据失败', { icon: 2 });
            });
        }
    },
    mounted() {
        this.get();
    }
});