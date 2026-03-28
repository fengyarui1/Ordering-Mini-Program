<template>
	<view class="wrap">
		<view class="card">
			<view class="title">用户登录</view>
			<u-input v-model="form.phone" type="number" placeholder="手机号（11位）" maxlength="11" :clearable="true" />
			<u-gap height="20" />
			<u-input v-model="form.password" type="password" placeholder="密码" :password-icon="true" :clearable="true" />
			<u-gap height="30" />
			<u-button type="error" :loading="loading" @click="submit">登录</u-button>
			<u-gap height="20" />
			<view class="links">
				<text class="link" @click="goRegister">没有账号？去注册</text>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				loading: false,
				form: {
					phone: '',
					password: ''
				}
			}
		},
		methods: {
			goRegister() {
				uni.navigateTo({
					url: '/pages/auth/register'
				})
			},
			submit() {
				const phone = (this.form.phone || '').trim()
				const password = this.form.password || ''
				if (!/^\d{11}$/.test(phone)) {
					this.$u.toast('请输入11位手机号')
					return
				}
				if (!password || password.length < 6) {
					this.$u.toast('密码至少6位')
					return
				}
				this.loading = true
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=loginUser',
					method: 'POST',
					header: {
						'Content-Type': 'application/json'
					},
					data: {
						phone,
						password
					},
					success: (res) => {
						if (res.statusCode === 200 && res.data && res.data.success) {
							uni.setStorageSync('user', res.data.data)
							this.$u.toast('登录成功')
							setTimeout(() => {
								uni.navigateBack()
							}, 400)
						} else {
							this.$u.toast((res.data && res.data.message) || '登录失败')
						}
					},
					fail: () => {
						this.$u.toast('网络错误，请重试')
					},
					complete: () => {
						this.loading = false
					}
				})
			}
		}
	}
</script>

<style lang="scss" scoped>
	.wrap {
		min-height: 100vh;
		background: #f5f7fa;
		padding: 60rpx 30rpx;
	}

	.card {
		background: #fff;
		border-radius: 20rpx;
		padding: 40rpx 30rpx;
		box-shadow: 0 8rpx 24rpx rgba(0, 0, 0, 0.06);
	}

	.title {
		font-size: 40rpx;
		font-weight: 700;
		margin-bottom: 40rpx;
		color: #2c3e50;
	}

	.links {
		display: flex;
		justify-content: center;
	}

	.link {
		color: #EE2F37;
		font-size: 28rpx;
	}
</style>

