<template>
	<view class="wrap">
		<view v-if="subCurrent == 1">
			<view class="address">
				<view>
					<view class="u-font-weight">北京市朝阳区万豪公馆7号楼1单元1201</view>
					<view class="u-font-24 u-type-info u-m-t-15">
						<text class="u-m-r-10">Kaiyuan_Q</text>
						<text>188****8888</text>
					</view>
				</view>
				<view>
					<u-icon name="arrow-right" color="#909399"></u-icon>
				</view>
			</view>
			<u-gap height="20" bg-color="#f3f4f6"></u-gap>
		</view>

		<view class="u-flex u-row-between u-m-t-30 u-m-b-30 u-m-l-30 u-m-r-30">
			<view class="u-font-24 u-font-weight u-content-color">
				私房菜（万达广场店）
			</view>
			<view>
				<u-tag :text="subCurrent == 1 ? '外卖' : '堂食'" mode="dark" bg-color="#EE2F37" size="mini" />
			</view>
		</view>
		<view v-for="(item,index) in orderList" :key="index" class="u-flex list-box">
			<view>
				<image class="item-menu-image" :src="item.icon" mode="aspectFill"></image>
			</view>
			<view class="item-menu-name">
				<text class="u-font-26">{{item.name}}</text>
				<view class="u-line-2 u-font-20 u-type-info u-m-t-10 u-m-b-10">
					{{item.desc}}
				</view>
				<view class="u-flex u-row-between">
					<view class="u-font-weight u-font-24" style="color: #EE2F37;">
						<text class="u-font-20">￥</text>
						{{item.price}}
					</view>
					<view class="u-type-info u-font-22">
						x{{item.value}}
					</view>
				</view>
			</view>
		</view>

		<view class="u-cell-box">
			<u-cell-group :border="false">
				<u-cell-item title="用餐人数" :value="form.people ? form.people+'人' : '请选择'" :title-style="titleStyle"
					:value-style="valueStyle" hover-class="none" @click="PopupModal(0)" :border-bottom="false"
					v-if="subCurrent == 0"></u-cell-item>
				<u-cell-item title="配送时间" :value="form.mealsTime ? form.mealsTime : '请选择'" :title-style="titleStyle"
					:value-style="valueStyle" hover-class="none" @click="TimerShow = true" :border-bottom="false"
					v-else></u-cell-item>
				<u-cell-item title="优惠券" :value="selectedCoupon ? selectedCoupon.name + ' 减' + selectedCoupon.amount + '元' : '不使用'" 
					:title-style="titleStyle" :value-style="valueStyle" hover-class="none" @click="showCouponModal = true" :border-bottom="false"></u-cell-item>
				<u-cell-item title="留言" :border-bottom="false" :title-style="titleStyle"
					:value="form.leave ? (form.leave.length > 10 ? form.leave.slice(0, 10) + '...' : form.leave) : '无'"
					:value-style="valueStyle" hover-class="none" @click="PopupModal(1)"></u-cell-item>
			</u-cell-group>
		</view>

		<view class="price-summary">
			<view class="price-row">
				<text>商品金额</text>
				<text>￥{{originalPrice.toFixed(2)}}</text>
			</view>
			<view class="price-row discount" v-if="couponDiscount > 0">
				<text>优惠券</text>
				<text>-￥{{couponDiscount.toFixed(2)}}</text>
			</view>
			<view class="price-row total">
				<text>实付金额</text>
				<text>￥{{orderPrice.toFixed(2)}}</text>
			</view>
		</view>

		<u-gap height="100"></u-gap>

		<view class="u-bottom">
			<view class="u-bottom__wrap">
				<view class="u-font-weight u-font-40 u-m-l-20">
					<text class="u-font-24">￥</text>
					{{orderPrice.toFixed(2)}}
				</view>
				<view class="u-bottom__nums">共 {{orderNum}} 件商品</view>
			</view>
			<view class="u-bottom__place" @click="confirmPay">
				确认支付
			</view>
		</view>

		<u-popup v-model="PopupShow" mode="bottom" height="80%" border-radius="14" closeable :mask-close-able="false">
			<view v-if="!PopupPage">
				<view class="u-m-l-30 u-m-r-30 u-m-t-30">
					<view>
						<u-image src="/static/menu/index-dining.png" width="220" height="180"></u-image>
					</view>
					<view class="u-font-34 u-font-weight u-m-t-50 u-m-b-50">请选择用餐人数</view>
					<u-grid :col="4" :border="false" hover-class="none">
						<u-grid-item v-for="item in 12" :key="item" :custom-style="customStyle"
							@click="SelectPeople(item)">
							<view class="u-font-weight">
								{{item}}
							</view>
						</u-grid-item>
					</u-grid>
					<u-gap height="30"></u-gap>
				</view>
			</view>
			<view v-else>
				<view class="u-m-l-30 u-m-r-30 u-m-t-30">
					<view>
						<u-image src="/static/menu/index-leave.jpg" width="220" height="180"></u-image>
					</view>
					<view class="u-font-34 u-font-weight u-m-t-50 u-m-b-50">快捷标签</view>
					<u-grid :col="4" :border="false" hover-class="none">
						<u-grid-item v-for="item in tags" :key="item" :custom-style="customStyle"
							@click="SelectTags(item)">
							<view class="u-font-weight">{{item}}</view>
						</u-grid-item>
					</u-grid>
					<view class="u-font-34 u-font-weight u-m-t-50 u-m-b-50">自定义留言</view>
					<u-input type="textarea" placeholder="请填写您的需求" placeholder-style="color: #909399"
						:custom-style="inputStyle" v-model="form.leave"></u-input>
					<u-gap height="30"></u-gap>
				</view>
			</view>
		</u-popup>

		<u-popup v-model="showCouponModal" mode="bottom" height="60%" border-radius="14">
			<view class="coupon-popup">
				<view class="coupon-title">选择优惠券</view>
				<view class="coupon-option" @click="selectCoupon(null)">
					<view class="coupon-option-text">不使用优惠券</view>
				</view>
				<view class="coupon-option" v-for="(coupon, index) in userCoupons" :key="index" @click="selectCoupon(coupon)">
					<view class="coupon-option-left">
						<view class="coupon-amount">￥<text>{{coupon.amount}}</text></view>
						<view class="coupon-name">{{coupon.name}}</view>
					</view>
					<view class="coupon-option-right" v-if="selectedCoupon && selectedCoupon.id === coupon.id">
						<u-icon name="checkmark" color="#EE2F37"></u-icon>
					</view>
				</view>
				<view class="coupon-empty" v-if="userCoupons.length === 0">暂无可用优惠券</view>
			</view>
		</u-popup>

		<u-picker v-model="TimerShow" mode="time" :params="TimerParams" @confirm="mealsPicker"></u-picker>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				subCurrent: 0,
				form: {
					mealsTime: '',
					people: 0,
					leave: ''
				},
				orderList: [],
				orderPrice: 0,
				orderNum: 0,
				originalPrice: 0,
				couponDiscount: 0,
				selectedCoupon: null,
				userCoupons: [],
				showCouponModal: false,
				valueStyle: { fontSize: '26rpx' },
				titleStyle: { fontWeight: 'bold', color: '#333', fontSize: '26rpx' },
				PopupShow: false,
				PopupPage: false,
				TimerShow: false,
				TimerParams: { year: false, month: false, day: true, hour: true, minute: true, second: false },
				customStyle: { border: "20rpx solid #fff", borderRadius: "50rpx", padding: '40rpx 0', backgroundColor: '#f4f4f5' },
				tags: ['不放辣', '少放辣', '多放辣', '少盐', '不吃蒜', '不吃香菜', '不吃葱', '少油'],
				inputStyle: { backgroundColor: '#f3f4f6', borderRadius: "20rpx", padding: "30rpx" }
			}
		},
		onLoad(param) {
			this.subCurrent = param.subCurrent;
			uni.getStorage({
				key: 'dishData',
				success: (res) => {
					this.orderList = res.data.order;
					this.orderNum = res.data.menuNum;
					this.orderPrice = res.data.menuPrice;
					this.originalPrice = res.data.menuPrice;
				}
			});
			this.loadUserCoupons();
		},
		methods: {
			loadUserCoupons() {
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=getUserCoupons&status=0',
					method: 'GET',
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							this.userCoupons = res.data.data;
						}
					}
				});
			},
			selectCoupon(coupon) {
				this.selectedCoupon = coupon;
				if (coupon) {
					this.couponDiscount = parseFloat(coupon.amount);
					this.orderPrice = this.originalPrice - this.couponDiscount;
					if (this.orderPrice < 0) this.orderPrice = 0;
				} else {
					this.couponDiscount = 0;
					this.orderPrice = this.originalPrice;
				}
				this.showCouponModal = false;
			},
			PopupModal(param) {
				this.PopupPage = param === 1;
				this.PopupShow = true;
			},
			SelectTags(param) {
				if (this.form.leave === '') {
					this.form.leave = param;
				} else {
					this.form.leave = this.form.leave + '，' + param;
				}
			},
			SelectPeople(param) {
				this.form.people = param;
				this.PopupShow = false;
			},
			mealsPicker(param) {
				this.form.mealsTime = param.day + "日" + ' ' + param.hour + ":" + param.minute;
			},
			confirmPay() {
				if (this.subCurrent == 0) {
					if (!this.form.people) {
						this.$u.toast('请选择用餐人数');
						return;
					}
				}
				if (this.subCurrent == 1) {
					if (!this.form.mealsTime) {
						this.$u.toast('请选择配送时间');
						return;
					}
				}
				
				const items = this.orderList.map(item => ({
					id: item.id,
					name: item.name,
					price: parseFloat(item.price),
					quantity: item.value
				}));
				
				uni.request({
					url: 'http://localhost:8000/wechat.php?action=createOrder',
					method: 'POST',
					header: { 'Content-Type': 'application/json' },
					data: {
						items: items,
						order_type: this.subCurrent,
						remark: this.form.leave || '',
						coupon_id: this.selectedCoupon ? this.selectedCoupon.id : 0,
						coupon_discount: this.couponDiscount
					},
					success: (res) => {
						if (res.statusCode === 200 && res.data.success) {
							uni.setStorageSync('orderNo', res.data.data.order_no);
							uni.setStorageSync('orderId', res.data.data.order_id);
							uni.redirectTo({ url: '/subPack/index/indexPaysuccess' });
						} else {
							this.$u.toast('订单提交失败，请重试');
						}
					},
					fail: () => {
						this.$u.toast('网络错误，请重试');
					}
				});
			}
		}
	}
</script>

<style lang="scss">
	.wrap {
		.address { padding: 30rpx; display: flex; justify-content: space-between; align-items: center; }
		.u-cell-box { border-radius: 30rpx; margin: 30rpx 0; }
		.item-menu-image { width: 100rpx; height: 100rpx; border-radius: 20rpx; }
		.item-menu-name { display: flex; flex-direction: column; margin-left: 20rpx; width: 100%; }
		
		.u-bottom {
			position: fixed; bottom: 0; width: 100%; left: 0; right: 0; display: flex; z-index: 99;
			&__nums { border-left: 1px solid #606266; font-size: 24rpx; margin-left: 20rpx; padding-left: 20rpx; font-weight: bold; }
			&__wrap, &__place { display: flex; color: #fff; }
			&__wrap { width: 70%; padding: 30rpx 0 30rpx 30rpx; align-items: center; color: #303133; border-top: 1px solid #f3f4f6; background-color: white; }
			&__place { background-color: #EE2F37; width: 30%; text-align: center; flex-direction: column; justify-content: center; font-size: 32rpx; font-weight: bold; }
		}
		
		.list-box { padding: 20rpx 30rpx; margin: 0 30rpx 20rpx 30rpx; border-radius: 14rpx; box-shadow: 2px 0px 8px 0px rgba(243, 244, 246, 0.95); }
		
		.price-summary { margin: 20rpx 30rpx; padding: 20rpx; background: #fff; border-radius: 14rpx; }
		.price-row { display: flex; justify-content: space-between; padding: 10rpx 0; font-size: 26rpx; color: #666; }
		.price-row.discount { color: #EE2F37; }
		.price-row.total { font-size: 32rpx; font-weight: bold; color: #EE2F37; border-top: 1px solid #eee; margin-top: 10rpx; padding-top: 20rpx; }
		
		.coupon-popup { padding: 20rpx; }
		.coupon-title { font-size: 32rpx; font-weight: bold; text-align: center; padding: 20rpx 0; border-bottom: 1px solid #eee; }
		.coupon-option { display: flex; justify-content: space-between; align-items: center; padding: 20rpx; margin: 20rpx 0; background: #fff5f5; border-radius: 14rpx; border: 1px solid #ffcccc; }
		.coupon-option-left { display: flex; align-items: center; }
		.coupon-amount { color: #EE2F37; font-size: 28rpx; text { font-size: 40rpx; font-weight: bold; } }
		.coupon-name { margin-left: 20rpx; color: #666; font-size: 24rpx; }
		.coupon-empty { text-align: center; padding: 40rpx; color: #999; }
	}
</style>
