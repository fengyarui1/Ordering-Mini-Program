<template>
	<view>
		<view class="header">
			<view class="header__bg"></view>
			<view class="header__con">
				<view>
					<view class="header__name">{{ user ? user.username : '未登录' }}</view>
					<view class="header__sub" v-if="user">{{ user.phone }}</view>
				</view>
				<view class="header__avatar">
					<u-avatar src="/static/my/avatarurl.jpg" size="180"></u-avatar>
				</view>
			</view>
		</view>

		<view class="content">我的服务</view>
		<view class="grid-box">
			<u-grid :col="4" :border="false">
				<u-grid-item @click="handleSignIn">
					<u-icon name="/static/my/icon-1.png" :size="50"></u-icon>
					<view class="grid-box__text">积分签到</view>
				</u-grid-item>
				<u-grid-item @click="goIntegral">
					<u-icon name="/static/my/icon-2.png" :size="50"></u-icon>
					<view class="grid-box__text">积分商城</view>
				</u-grid-item>
				<u-grid-item @click="goCoupon">
					<u-icon name="/static/my/icon-3.png" :size="50"></u-icon>
					<view class="grid-box__text">领劵中心</view>
				</u-grid-item>
				<u-grid-item @click="showCustomerService">
					<u-icon name="/static/my/icon-4.png" :size="50"></u-icon>
					<view class="grid-box__text">联系客服</view>
				</u-grid-item>
			</u-grid>
		</view>

		<view class="u-m-l-30 u-m-r-30">
			<u-cell-group>
				<u-cell-item v-if="!user" icon="account" title="用户登录" @click="goLogin"></u-cell-item>
				<u-cell-item v-else icon="account-fill" title="退出登录" @click="logout"></u-cell-item>
				<u-cell-item icon="order" title="我的订单" @click="goOrder"></u-cell-item>
				<u-cell-item icon="coupon" title="我的优惠劵" @click="goCoupon"></u-cell-item>
			</u-cell-group>
		</view>
		
		<u-modal v-model="showModal" title="联系客服" :show-cancel-button="false" :show-confirm-button="true">
			<view class="modal-content">
				<view class="phone-label">客服电话</view>
				<view class="phone-number">12345678900</view>
				<view class="phone-tip">工作时间：9:00 - 21:00</view>
			</view>
		</u-modal>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				user: null,
				showModal: false
			}
		},
		onShow() {
			this.user = uni.getStorageSync('user') || null
		},
		methods: {
			goLogin() {
				uni.navigateTo({
					url: '/pages/auth/login'
				})
			},
			logout() {
				uni.removeStorageSync('user')
				this.user = null
				this.$u.toast('已退出')
			},
			goOrder() {
				uni.switchTab({
					url: '/pages/order/order'
				});
			},
			showCustomerService() {
				this.showModal = true;
			},
			handleSignIn() {
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=signIn',
					method: 'POST',
					header: { 'Content-Type': 'application/json' },
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							this.$u.toast(res.data.message);
						} else {
							this.$u.toast(res.data.message || '签到失败');
						}
					},
					fail: () => {
						this.$u.toast('网络错误');
					}
				});
			},
			goIntegral() {
				uni.navigateTo({
					url: '/pages/integral/integral'
				});
			},
			goCoupon() {
				uni.navigateTo({
					url: '/pages/coupon/myCoupon'
				});
			}
		}
	}
</script>

<style lang="scss">
	.header {
		&__bg {
			height: 350rpx;
			background-color: #EE2F37;
		}

		&__con {
			display: flex;
			justify-content: space-between;
			background-color: white;
			width: 90%;
			margin: -100rpx auto 0 auto;
			border-radius: 14rpx;
			padding: 20rpx 30rpx 30rpx 30rpx;
			box-shadow: 2px 0px 8px 0px rgba(243, 244, 246, 0.95);
		}

		&__avatar {
			margin-top: -30rpx;
		}

		&__name {
			font-weight: bold;
			font-size: 34rpx;
		}

		&__sub {
			font-size: 24rpx;
			color: $u-type-info;
			margin-top: 10rpx;
		}
	}

	.content {
		font-weight: bold;
		font-size: 30rpx;
		margin: 60rpx 30rpx 30rpx 30rpx;
	}

	.grid-box {
		margin: 0 30rpx;
		box-shadow: 2px 0px 8px 0px rgba(243, 244, 246, 0.95);
		border-radius: 14rpx;

		&__text {
			margin-top: 20rpx;
			font-size: 24rpx;
			font-weight: bold;
		}
	}
	
	.modal-content {
		padding: 20rpx;
		text-align: center;
	}
	
	.phone-label {
		font-size: 28rpx;
		color: #666;
		margin-bottom: 20rpx;
	}
	
	.phone-number {
		font-size: 48rpx;
		font-weight: bold;
		color: #EE2F37;
		margin-bottom: 20rpx;
	}
	
	.phone-tip {
		font-size: 24rpx;
		color: #999;
	}
</style>
