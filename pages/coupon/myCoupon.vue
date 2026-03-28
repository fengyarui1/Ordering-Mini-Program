<template>
	<view class="container">
		<view class="tabs">
			<view class="tab" :class="{active: currentTab === 0}" @click="currentTab = 0; loadCoupons()">未使用</view>
			<view class="tab" :class="{active: currentTab === 1}" @click="currentTab = 1; loadCoupons()">已使用</view>
			<view class="tab" :class="{active: currentTab === 2}" @click="currentTab = 2; loadCoupons()">已过期</view>
		</view>
		
		<view class="coupon-list">
			<view class="empty" v-if="coupons.length === 0">暂无优惠券</view>
			<view class="coupon-item" v-for="(coupon, index) in coupons" :key="index" :class="{used: coupon.status === 1, expired: coupon.status === 2}">
				<view class="coupon-left">
					<view class="coupon-amount">￥<text>{{coupon.amount}}</text></view>
					<view class="coupon-name">{{coupon.name}}</view>
				</view>
				<view class="coupon-right">
					<view class="coupon-status">
						<text v-if="coupon.status === 0">未使用</text>
						<text v-else-if="coupon.status === 1">已使用</text>
						<text v-else>已过期</text>
					</view>
					<view class="coupon-expire" v-if="coupon.expired_at">有效期至{{coupon.expired_at}}</view>
				</view>
			</view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				currentTab: 0,
				coupons: []
			}
		},
		onLoad() {
			this.loadCoupons();
		},
		methods: {
			loadCoupons() {
				uni.request({
					url: `http://localhost:8000/wechat.php?action=getUserCoupons&status=${this.currentTab}`,
					method: 'GET',
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							this.coupons = res.data.data;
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
	
	.tabs {
		display: flex;
		background: #fff;
		padding: 20rpx 0;
	}
	
	.tab {
		flex: 1;
		text-align: center;
		font-size: 28rpx;
		color: #666;
		padding-bottom: 10rpx;
		border-bottom: 4rpx solid transparent;
		
		&.active {
			color: #667eea;
			border-bottom-color: #667eea;
		}
	}
	
	.coupon-list {
		padding: 20rpx;
	}
	
	.empty {
		text-align: center;
		padding: 100rpx;
		color: #999;
		font-size: 28rpx;
	}
	
	.coupon-item {
		display: flex;
		background: #fff;
		border-radius: 16rpx;
		margin-bottom: 20rpx;
		overflow: hidden;
		
		&.used, &.expired {
			opacity: 0.6;
		}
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
		width: 250rpx;
		display: flex;
		flex-direction: column;
		justify-content: center;
		align-items: center;
		background: #fff;
	}
	
	.coupon-status {
		font-size: 28rpx;
		color: #333;
		font-weight: bold;
	}
	
	.coupon-expire {
		font-size: 22rpx;
		color: #999;
		margin-top: 10rpx;
	}
</style>
