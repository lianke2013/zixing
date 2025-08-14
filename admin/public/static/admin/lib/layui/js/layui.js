/**
 * Layui - 简约而不简单的模块化前端 UI 框架
 * 简化版，用于测试
 */

!function(win){
  "use strict";
  
  var Layui = function(){
    this.v = '2.6.8'; //版本号
    this.cache = {};  // 模块缓存
  };
  
  // 定义模块
  Layui.prototype.define = function(deps, factory){
    var that = this;
    
    // 如果只传入一个参数
    if(typeof deps === 'function'){
      factory = deps;
      deps = [];
    }
    
    // 模拟模块加载完成
    if(typeof factory === 'function'){
      var exports = {};
      factory(function(app, obj){
        exports = obj || app;
        layui[app] = exports;
        layui.cache[app] = exports;
      });
    }
    
    return this;
  };
  
  // 使用模块
  Layui.prototype.use = function(apps, callback){
    var that = this;
    var apps = typeof apps === 'string' ? [apps] : apps;
    
    // 模拟加载完成
    var result = {};
    for(var i = 0; i < apps.length; i++){
      var app = apps[i];
      result[app] = layui[app] || {};
    }
    
    if(typeof callback === 'function'){
      setTimeout(function(){
        callback(result);
      }, 10);
    }
    
    return this;
  };
  
  // 表单模块
  Layui.prototype.form = {
    render: function(type){
      console.log('Form render:', type);
      return this;
    },
    on: function(event, callback){
      console.log('Form event bind:', event);
      return this;
    },
    verify: function(settings){
      console.log('Form verify settings:', settings);
      return this;
    }
  };
  
  // Layer模块（简化版）
  Layui.prototype.layer = {
    msg: function(content, options, end){
      console.log('Layer msg:', content, options);
      alert(content);
      if(typeof end === 'function') end();
      return this;
    },
    
    confirm: function(content, options, yes, cancel){
      console.log('Layer confirm:', content, options);
      if(typeof options === 'function'){
        yes = options;
        options = {};
      }
      var result = confirm(content);
      if(result && typeof yes === 'function') yes();
      if(!result && typeof cancel === 'function') cancel();
      return this;
    }
  };
  
  // jQuery兼容对象
  var $ = function(selector){
    return new $.fn.init(selector);
  };
  
  $.fn = $.prototype = {
    init: function(selector){
      this.selector = selector;
      return this;
    },
    
    ajaxSetup: function(options){
      console.log('Ajax setup:', options);
      this.ajaxSettings = options;
      return this;
    },
    
    on: function(event, handler){
      console.log('Event bind:', event);
      return this;
    },
    
    data: function(key, value) {
      // 简化的data方法
      if (arguments.length === 1) {
        // 获取数据
        return this.selector ? this.selector.getAttribute('data-' + key) : undefined;
      } else {
        // 设置数据
        if (this.selector) {
          this.selector.setAttribute('data-' + key, value);
        }
        return this;
      }
    },
    
    attr: function(key, value) {
      // 简化的attr方法
      if (arguments.length === 1) {
        // 获取属性
        return this.selector ? this.selector.getAttribute(key) : undefined;
      } else {
        // 设置属性
        if (this.selector) {
          this.selector.setAttribute(key, value);
        }
        return this;
      }
    },
    
    val: function(value) {
      // 简化的val方法
      if (arguments.length === 0) {
        // 获取值
        return this.selector ? this.selector.value : undefined;
      } else {
        // 设置值
        if (this.selector) {
          this.selector.value = value;
        }
        return this;
      }
    },
    
    prop: function(key, value) {
      // 简化的prop方法
      if (arguments.length === 1) {
        // 获取属性
        return this.selector ? this.selector[key] : undefined;
      } else {
        // 设置属性
        if (this.selector) {
          this.selector[key] = value;
        }
        return this;
      }
    }
  };
  
  $.fn.init.prototype = $.fn;
  
  // 添加静态方法
  $.post = function(url, data, callback) {
    console.log('POST request to:', url, data);
    // 模拟POST请求
    setTimeout(function() {
      if (typeof callback === 'function') {
        callback({code: 0, msg: '操作成功'});
      }
    }, 100);
  };
  
  // 创建一个layui实例
  var layui = new Layui();
  
  // 暴露为全局模块
  win.layui = layui;
  win.$ = $;
  
  // 模拟文档就绪
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Layui loaded');
  });
  
}(window);