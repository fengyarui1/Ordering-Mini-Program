<template>
	<view class="container">
		<view class="header">
			<view class="user-info">
				<view class="user-info__name">测试用户</view>
				<view class="user-info__points">当前积分：{{userInfo.points}}</view>
			</view>
		</view>
		
		<view class="coupon-list">
			<view class="coupon-item" v-for="(coupon, index) in coupons" :key="index">
				<view class="coupon-left">
					<view class="coupon-amount">￥<text>{{coupon.amount}}</text></view>
					<view class="coupon-name">{{coupon.name}}</view>
				</view>
				<view class="coupon-right">
					<view class="coupon-points">{{coupon.points_required}}积分</view>
					<view class="coupon-exchange" @click="exchangeCoupon(coupon)">立即兑换</view>
				</view>
			</view>
		</view>
		
		<view class="tips">
			<view class="tips-title">兑换说明</view>
			<view class="tips-item">1. 兑换优惠券需要消耗对应积分</view>
			<view class="tips-item">2. 兑换成功后，优惠券有效期30天</view>
			<view class="tips-item">3. 每次下单只能使用一张优惠券</view>
			<view class="tips-item">4. 订单完成后将获得与金额等值的积分</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				userInfo: {},
				coupons: []
			}
		},
		onLoad() {
			this.loadData();
		},
		onShow() {
			this.loadUserInfo();
		},
		methods: {
			loadData() {
				this.loadCoupons();
				this.loadUserInfo();
			},
			loadUserInfo() {
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=getUserInfo',
					method: 'GET',
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							this.userInfo = res.data.data;
						}
					}
				});
			},
			loadCoupons() {
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=getCoupons',
					method: 'GET',
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							this.coupons = res.data.data;
						}
					}
				});
			},
			exchangeCoupon(coupon) {
				if (!coupon || !coupon.id) {
					this.$u.toast('优惠券信息错误');
					return;
				}
				
				uni.showModal({
					title: '确认兑换',
					content: `确定要消耗${coupon.points_required}积分兑换${coupon.name}吗？`,
					success: (res) => {
						if (res.confirm) {
							uni.request({
								url: 'http://localhost:8000/wechat.php?action=exchangeCoupon',
								method: 'POST',
								header: {'Content-Type': 'application/json'},
								data: {coupon_id: coupon.id},
								success: (res) => {
									if (res.statusCode === 200 && res.data.success) {
										this.$u.toast('兑换成功');
										this.userInfo.points = res.data.data.remaining_points;
									} else {
										this.$u.toast(res.data.message || '兑换失败');
									}
								}
							});
						}
					}
				});
			}
		}
	}
</script>

<style lang="scss">
	.container {
		min-height: 100vh;
		background: #f5f5f5;
	}
	
	.header {
		background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
		padding: 40rpx 30rpx;
		color: #fff;
	}
	
	.user-info {
		&__name {
			font-size: 36rpx;
			font-weight: bold;
			margin-bottom: 10rpx;
		}
		&__points {
			font-size: 28rpx;
			opacity: 0.9;
		}
	}
	
	.coupon-list {
		padding: 20rpx;
	}
	
	.coupon-item {
		display: flex;
		background: #fff;
		border-radius: 16rpx;
		margin-bottom: 20rpx;
		overflow: hidden;
		box-shadow: 0 2rpx 10rpx rgba(0,0,0,0.05);
	}
	
	.coupon-left {
		flex: 1;
		background: #ff6b6b;
		color: #fff;
		padding: 30rpx;
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
	}
	
	.coupon-amount {
		font-size: 32rpx;
		text {
			font-size: 56rpx;
			font-weight: bold;
		}
	}
	
	.coupon-name {
		font-size: 24rpx;
		margin-top: 10rpx;
	}
	
	.coupon-right {
		width: 200rpx;
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		background: #fff;
	}
	
	.coupon-points {
		font-size: 24rpx;
		color: #666;
		margin-bottom: 15rpx;
	}
	
	.coupon-exchange {
		background: #667eea;
		color: #fff;
		padding: 10rpx 30rpx;
		border-radius: 30rpx;
		font-size: 24rpx;
	}
	
	.tips {
		padding: 30rpx;
		background: #fff;
		margin: 20rpx;
		border-radius: 16rpx;
	}
	
	.tips-title {
		font-size: 28rpx;
		font-weight: bold;
		margin-bottom: 20rpx;
	}
	
	.tips-item {
		font-size: 24rpx;
		color: #666;
		line-height: 40rpx;
	}
</style>
