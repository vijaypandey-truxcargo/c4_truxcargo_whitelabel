<script>
function CreatePDFfromHTML() {
    var HTML_Width = $(".api").width();
    var HTML_Height = $(".api").height();
    var top_left_margin = 10;
    var PDF_Width = HTML_Width + (top_left_margin * 2);
    var PDF_Height = (PDF_Width * 1.5) + (top_left_margin * 2);
    var canvas_image_width = HTML_Width;
    var canvas_image_height = HTML_Height;

    var totalPDFPages = Math.ceil(HTML_Height / PDF_Height) - 1;

    html2canvas($(".api")[0]).then(function (canvas) {
        var imgData = canvas.toDataURL("image/jpeg", 1.0);
        var pdf = new jsPDF('p', 'pt', [PDF_Width, PDF_Height]);
        pdf.addImage(imgData, 'JPG', top_left_margin, top_left_margin, canvas_image_width, canvas_image_height);
        for (var i = 1; i <= totalPDFPages; i++) { 
            pdf.addPage(PDF_Width, PDF_Height);
            pdf.addImage(imgData, 'JPG', top_left_margin, -(PDF_Height*i)+(top_left_margin*4),canvas_image_width,canvas_image_height);
        }
        pdf.save("api.pdf");
     });
} 
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.min.js"></script>
<script type="text/javascript" src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
<style>
     .card h4 {
        font-size: 1.1rem;
    color: #7939cc;
}
.url {
    background: #fff59d;
    padding: 11px;
    font-weight: 600;
    width: fit-content;
}
    ol{margin:0 0 1.5em;
  padding:0;
  counter-reset:item;}
    ol li{margin-bottom: 14px;
    padding: 0 0 0 24px;
  text-indent:-21px;
  list-style-type:none;
  counter-increment:item;
}
ol>li:before {
  display:inline-block;
  width:1.5em;
  padding-right:0.5em;
  font-weight:bold;
  text-align:right;
  content:counter(item) ".";
}
.table-bordered td{padding: 9px;
    border-color: #000;}
ol li ul li{list-style: lower-roman;
    text-indent: 0;
    padding: 0 0 0 8px;}
</style>  
<div class="content-inner hlo container-fluid pb-0" id="page_layout">  
        <div class="col-12 mt-3" style="display: inline-block;">
            <button class="pull-right btn btn-warning rounded-pill m-2" onclick="CreatePDFfromHTML()" ><i class="fa fa-download"></i> Download</button> 
        </div>
        <div class="card api" id="api">
            <div class="card-body">
                <div class="col-lg-12">  
                    <h2 class="text-center card-title blue mb-3 text-bold">B2B API Integration Document</h2>
                    <h3>Introduction </h3>
                    <p>Welcome to the B2B-API Developer Hub! Here, you'll find extensive guides and documentation to help you get up and running with the TRUXCARGO API quickly. If you run into any issues, our support team is ready to assist you. The Truxcargo B2B API is built around REST principles, featuring easy-to-follow, resource-oriented URLs, and uses HTTP response codes to indicate errors. We also support cross-origin resource sharing (CORS), ensuring secure interaction with our API from client-side web applications.</p>
                     <div class="table-responsive border rounded">
                    <table class="table-responsive table table-striped">
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Business Terminology</b></th>
                                <th><b>System Concepts</b></th>
                            </tr>
                            <tr>
                                <td>lrnum</td>
                                <td>LR Number (Shipment Identifier)</td>
                            </tr>
                            <tr>
                                <td>Waybills</td>
                                <td>Set of waybill number first one is master waybill</td>
                            </tr>
                            <tr>
                                <td>Order ID</td>
                                <td>Associated ID with every shipment, which ideally should be unique</td>
                            </tr>
                            <tr>
                                <td>Key</td>
                                <td>Only Authentication Parameter which will access all the APIs</td>
                            </tr>
                            <tr>
                                <td>Warehouse</td>
                                <td>Warehouse location from where actual shipments or orders will be picked.</td>
                            </tr>
                            <tr>
                                <td>Services Types</td>
                                <td><strong>Prepaid, COD, To-Pay and Franchise-ToPay shipments</strong>: Picking up products from client warehouses and delivering them to end customer or back to the origin.   </td>
                            </tr> 
                        </tbody>
                    </table>
                     </div>     
                    <hr>
                   <h3 class="mt-5">Package Lifecycle</h3>
                    <p>Any package travels to end customer with the involvement of client and Truxcargo. For Truxcargo  is a term used to describe the movement of goods from a transportation hub to a final destination in the home and from consignee's address to client warehouse location.</p>
                    <p>As soon an order gets placed by customer or end client, softdata receives at business end of client(in website/or any other interface by which customer creates order), which needs to be pushed to Truxcargo system to create the same order for us.</p>
                    
                    <p>To successfully place genuine order,it is mandate to identify first that the pincode is servicable by us or not, only then order should get created at our Truxcargo system which is identified by waybill which is a unique number that is assigned to every order.</p>
                    <p>Later stage involves the generation of packing slip that should hold bar code for us to scan the shipment, and informing Truxcargo for the pickup of the shipment.</p>
                    <p>   Once shipment starts its journey,it can be tracked with the different scans and status at different stages.This is basically a simple forward flow where the shipment travels from client warehouse to end customer.</p>
                    <img src="<?= base_url('assets/images/b2b_flow.jpg');?>" class="w-100">
                    <h4 class="mt-4 mb-3">Different Status and Scans For Every Package Life Cycle</h4>
                    <h5><b>New Status Types in system:</b></h5>
                    <div class="table-responsive border rounded">
                   <table class="table-responsive table table-striped" >
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Status</b></th>
                                <th ><b>Description</b></th>
                            </tr>
                            <tr>
                                <td><b>Manifested</b></td>
                                <td>When shipment’s soft data is API pushed/manually uploaded to HQ from client’s system</td>
                            </tr>
                            <tr>
                                <td><b>Not Picked</b></td>
                                <td>When Shipment is not physically Picked up from Client's Warehouse</td>
                            </tr>
                            <tr>
                                <td><b>In­ Transit</b></td>
                                <td>When a Shipment is in transit to its DC after physical pick up</td>
                            </tr>
                            <tr>
                                <td><b>Pending</b></td>
                                <td>When a shipment has reached DC but not yet dispatched for delivery</td>
                            </tr>
                            <tr>
                                <td><b>Dispatched</b></td>
                                <td>When a shipment is dispatched for delivery to end customer</td>
                            </tr> 
                            <tr>
                                <td><b>Delivered</b></td>
                                <td>When a shipment is accepted by the end customer</td>
                            </tr>
                            <tr>
                                <td><b>RTO</b></td>
                                <td>When a shipment is returned to Origin</td>
                            </tr>
                        </tbody>
                    </table>
                    </div>
                    <hr>
                    
                    <h3 class="mt-4">Pre-Requisites For Integration</h3>
                    <p>To get your integration starts, there are few must to have checkpoints that should be completed which are as follows</p>
                    <p>**Client Account Information** Please contact your BD/CS relation manager in Truxcargo who is handling your account from business side for this. They will provide you the UserId and <b>API Key</b>(which is unique for each account to access the API URLs, it is 08-16 long in the string format)</p>
                    <h4 class="mt-4">REQUEST HEADERS</h4>
                    <p><b>Accept:</b> application/json<br><b>Content-Type:</b> application/json<p>
                    <hr>
                    <h3 class="mt-4">Steps Of Integration</h3>
                    <p>As per the business needs depending upon the scale and automation which one wants to achieve, classification among APIs are being done,i.e. Must To Have and Can Have</p>
                    
                    <h4 class="mt-4"><a href="#pincode">1. Check the pin-code serviceability</a></h4>
                    <p>API to check whether the pincode for delivery address is serviceable or not.</p>
                    
                    <h4 class="mt-4"><a href="#warehouse">2. Warehouses locations</a></h4>
                    <p>Pickup location are required to be created from where pickup has to be done. One time pickup location can also be created through Warehouse creation API.</p>
                    
                    <h4 class="mt-4"><a href="#order">3. Order creation</a></h4>
                    <p>The soft data of the shipment needs to be pushed to Truxcargo system via Order Creation API. While manifesting the order, waybill can be given in response. </p>
                    
                    <h4 class="mt-4"><a href="#label">4. Shipping label</a></h4>
                    <p>The packing slip api provides all information required to be on the shipment packing slip and a client can design it as per the requirement.</p>
                    
                    <h4 class="mt-4"><a href="#pickup">5. Create Pickup Request API</a></h4>
                    <p>Once the order has been created, pickup request to pick the shipment will be done through this API.</p>
                    
                    <h4 class="mt-4"><a href="#track">6. Track Shipment</a></h4>
                    <p>Order created in the system can be tracked via tracking API. Waybill will be the required input for this API.</p>
                    
                    <h4 class="mt-4"><a href="#cancel">7. Cancel the order</a></h4>
                    <p>You can use cancellation API, but you have to make sure that the order is in right state in order to be cancelled.</p>
                    
                    <h4 class="mt-4"><a href="#pod">8. POD the order</a></h4>
                    <p>You can use pod API, but you have to make sure that the order is delivered.</p>
                    
                    <h4 class="mt-4"><a href="#calc">9. Shipping Cost</a></h4>
                    <p>This API facilitates calculation of the shipping charges for the shipments.</p>
                    
                    <hr>
                    <h3 class="mt-4 mb-3">Best practices for developer support</h3>
                    <p>1. Understand the REST URL call whether one is GET or POST</p>
                    <p>2. In every POST URL, authorization key needs to be passed which is (api-key) i.e., if API Key is 787yguhbhb7755667. </p>
                    <p>3. Complete testing should be done before moving into production</p>
                    <p>4. All production REST URLs are similar to TEST URL</p>
                    <p>5. For all operational queries,drop mail to support@truxcargo.com</p>
                    <p>6. For all technical queries, drop mail to kavita.sharma@truxcargo.com</p>
                    
                    <hr>
                    <div id="pincode" class="apidiv">
                    <h3 class="mt-4 mb-3">Pin-code Serviceability API</h3>
                    <p>The Pincode Serviceability API is used to validates whether the specific pincodes are serviceable or not.</p>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/pincode/parameter</p>
                    
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample Pincode URL</div>
                                <div class="code-body">
                                    <p>https://b2b.truxcargo.com/api/pincode/110033</p>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
            "pincode": "110033",
            "city": "NEW DELHI",
            "center": "Abohar_DC (Punjab)",
            "serviceability": "Yes",
            "oda": "False"
        }    
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       <hr>
                    </div>
                    <div id="warehouse" class="apidiv">
                    <h3 class="mt-4 mb-3"> Warehouse Creation API</h3>
                    <p>Our system treats every pickup location from where order needs to be picked up as a warehouse, and hence before creating an order, the client warehouse needs to be created in our system.</p>
                    <p>Successful response of the API returns the details which have been passed in the fields of the payload in the API along with the success message in JSON format</p>
                    
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/warehouse</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for warehouse creation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"name":"client name",
"phone":"phone no",
"email":"abc@gmail.com",
"city":"Delhi",
"state":"Delhi",
"pincode":"110033",
"warehouse":"warehouse name",
"address":"full address"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Add Warehouse.",
    "data": {
        "pin_code": "110033",
        "city": "Delhi",
        "state": "Delhi",
        "country": "INDIA",
        "country_code": "IN",
        "address_details": {
            "address": "full address",
            "contact_person": "client name",
            "phone_number": "phone no",
            "email": "abc@gmail.com"
        },
        "same_as_fwd_add": true,
        "name": "warehouse name"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="order" class="apidiv">
                    <h3 class="mt-4 mb-3"> Order Creation API</h3>
                    <p>Every time an order is created a unique lrnum is dynamically assigned to it. Order creation required all the important details of products like ,seller details, warehouse details, quality checks, consignee name, phone and address and other important information.
                        <br> **E-waybill**: As per government guidelines, if the total shipment cost exceeds 50,000, then there is requirement of e-waybill, which needs to be passed from the client end.This is a mandatory field required at the time of order creation (if the shipment cost exceeds 50,000 INR)</p>
                    <h4 class="mt-4 mb-3"><b>Important Points which needs to be considered while order creation</b></h4>
                    <ol>
                        <li>Order ID should be unique for every new order manifested in our system ideally.</li>
                        <li>Payment_mode will be COD, Prepaid, To-Pay or Franchise-ToPay when the order is created</li>
                        <li>Pickup location to be passed in the API needs to be exactly the same as the name of the warehouse registered. The name is also case sensitive. An error is thrown to indicate any differences in the name of the pickup location.</li>
                        <li>Also, our system does not accept special characters in the REST API,<br>Characters: &, #, %, ; ,\</li>
                        <li>Mandatory Fields: Pin, phone and address are the mandatory keys to be passed in all shipment flows.</li>
                    </ol>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/creation</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for order creation</div>
                                <div class="code-body">
                                    <pre>{
"key": "test/production key",
"warehouse":"warehouse name",
"mode":"Prepaid", <small>// Prepaid/CoD/To-Pay/Franchise-ToPay</small>
"amount":0,
"profit":"", <small>// in case of franchise topay</small>
"description":"box",
"weight":"12",  <small>// in kg</small>
"order_id":["order12"],
"qty" : ["2"],
"count": ["1","1"],
"length": ["20","12"], <small>// dimension in cm</small>
"width": ["13","22"],
"height": ["14","32"],
"ewaybill": [""],  <small>// if invoice value>=50000</small>
"n_value": ["1130"],
"inv": ["inv1"],
"seller_gst_tin":"",
"consignee_gst_tin" : "",
"insurance":"Yes/No", 
"store_code" :"",   <small>// Destination Details Below</small>
"company":"company name", 
"name":"customer name",
"phone":"phone no",
"pincode":"pincode",
"address":"address details",
"city" :"city",
"state" :"state"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Added Order",
    "data": {
        "status": "Complete",
        "job_id": "202106048",
        "lrnum": "202106048",
        "waybills": "3056378238,3056378239,3056378240"
    }
}</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <h3 class="mt-4 mb-3"> API to fetch lrnum/waybills </h3>
                    <p>This api fetch the lrnum and waybills against job_id which is get in response of order creation api</p>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/process</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for fetch lrnum</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"job_id":"job_id"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "status": "Complete",
        "lrnum": "208998612",
        "waybills": "23456778,23456779"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="label" class="apidiv">
                    <h3 class="mt-4 mb-3">Shipping Label Creation API</h3>
                    <p>Shipping Label API provide you auto generate label, as same shipping label can be fetched directly from the panel.</p>
                     
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/label</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for shipping label</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"202106043",
"size":"a4" <small>//a4/md/sm/std</small>
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": [
        "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgFUCAMAAAAOD0cQA",
        "data:image/png;base64,iVBORw0KGAAAXIAAAFUCAMAAAAOD0cQAAAC1lBMVE",
       "data:image/png;base64,UhEUgAAAXIAAAFUCAMAAAAOD0cQAAAC1l"
    ]
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                     <hr>
                     </div>
                    <div id="pickup" class="apidiv">
                    <h3 class="mt-4 mb-3">Pickup Request Creation API</h3>
                    <p>In order to inform our system for the order to be picked up from the warehouse, pickup request creation API facilitates creation of a pickup request in our system to further collect the shipments.</p>
                    <p>It takes the four inputs, i.e., pickup time, date, warehouse name, and the quantity and return pickup_id in a successful response.</p>
                     
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/pickup</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for shipping label</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"warehouse":"xxxxxxxxxxx", <small>//  warehouse / pick up location in the system</small>
"package_count":1,
"pickup_date" : "2021-01-25",
"pickup_time" : "18:30:00"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Add Pickup Request",
    "data": {
        "pickup_time": "18:30:00",
        "pickup_date": "2021-09-09",
        "pickup_location": "xxxxxxxxxxx",
        "expected_package_count": 1,
        "pickup_id": "2456764",
        "incoming_center_name": "Kolkata_Sonarpur_DC"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    </div>
                    <div id="track" class="apidiv">
                    <h3 class="mt-4 mb-3">Order Tracking API</h3>
                    <p>Package tracking API retrieves the package details and the current status of the package.</p>
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/tracking</p>
                     
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for tracking</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"lrnum no."
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "shipment": {
            "lrnum": "202106043",
            "master_waybill": "3056378221",
            "order_id": "H1",
            "OrderType": "Prepaid",
            "codAmt": "0",
            "manifestDate": "2021-09-08 11:51:46",
            "pickupDate": "",
            "status": "Manifested",
            "remark": "",
            "statusDate": "",
            "deliveredDate": null,
            "scaninfo": [
                {
                    "status": "Manifested",
                    "location": "Delhi",
                    "remark": "Shipment Manifested",
                    "date": "Sep 08, 2021 11:51 AM"
                }
            ],
            "Consignee": {
                "Name": "Observation Home",
                "Telephone": "9034671709",
                "Address": "Observation Home, near ADR Centre, ",
                "City": "Rajpura",
                "State": "Punjab",
                "Pincode": "134003"
            },
            "Pickup": {
                "Warehouse": "Trux Cargo HQ",
                "Name": "Gaurav Sharma",
                "Address": "12TH floor GD-ITL tower NSP",
                "City": "Delhi",
                "State": "Delhi",
                "Pincode": "110034"
            }
        }
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="cancel" class="apidiv">
                    <h3 class="mt-4 mb-3">Cancel Order API</h3>
                    <p>Cancel Order API facilitates cancellation of an existing shipment. It comes under advance API integration, as order can be cancelled from Panel as well.</p>
                    <h4 class="red bold">Allowed statuses to cancel a package</h4>
                    <p class="bold">Manifested</p>
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/cancel</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for cancellation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"202106043"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "shipment 202106043 will be cancel soon"
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       
                     <hr>
                    </div>
                     <div id="pod" class="apidiv">
                    <h3 class="mt-4 mb-3">POD Order API</h3>
                    <p>POD Order API facilitates download the proof of delivery of delivered shipment.</p>
                    <h4 class="red bold">Allowed status for pod of a package</h4>
                    <p class="bold">Delivered</p>
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/pod</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for pod</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"202106043"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": "data:image/jpg?response-content-disposition=attachment%3B&X\
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       
                     <hr>
                    </div>
                    
                    <div id="calc" class="apidiv">
                    <h3 class="mt-4 mb-3">Shipping Charge API</h3>
                    <p>This API facilitates calculation of the shipping charges for the shipments. This is to be noted that it roughly calculates the charges and give approximated values only.</p>
                     
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/calculator</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">shipping Charge</div>
                                <div class="code-body">
                                    <pre>{
"key": "test/production key",
"origin":"110033",
"destination":"110085",
"mode":"Prepaid",
"invoice_value": "1130",
"cod_amount":0,
"profit":"",
"weight":"1",
"qty": ["1"],
"length": ["20"],
"width": ["13"],
"height": ["14"],
"insurance":"No",
"profit" :""
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": [
        {
            "panel": "TRUXCARGODENSE B2B",
            "total": "565.83",
            "charged_weight": 34,
            "vol_weight": "4.48",
            "min_amt": "450+ GST",
            "rate": "4.4",
            "weight_charge": "149.6",
            "unit": "kg",
            "docket": "100",
            "fuel": "29.92",
            "rov": "100",
            "oda": "0",
            "fm": "100",
            "green": "0",
            "abc": "0",
            "cod_charge": "0",
            "handling": "0",
            "gst": "86.31"
        },
        {
            "panel": "Delhivery Cargo",
            "total": "666.94",
            "charged_weight": 34,
            "vol_weight": "3.41",
            "min_amt": "450+ GST",
            "rate": "6.5",
            "weight_charge": "221",
            "unit": "kg",
            "docket": "100",
            "fuel": "44.2",
            "rov": "100",
            "oda": "0",
            "fm": "100",
            "green": "0",
            "abc": "0",
            "cod_charge": "0",
            "handling": "0",
            "gst": "101.74"
        },
        {
            "panel": "Delhivery Lite",
            "total": "594.72",
            "charged_weight": 34,
            "vol_weight": "2.69",
            "min_amt": "500+ GST",
            "rate": "5",
            "weight_charge": "170",
            "unit": "kg",
            "docket": "100",
            "fuel": "34",
            "rov": "100",
            "oda": "0",
            "fm": "100",
            "green": "0",
            "abc": "0",
            "cod_charge": "0",
            "handling": "0",
            "gst": "90.72"
        }
    ]
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       
                     <hr>
                    </div>
                    
                    <h3 class="mt-4 mb-3">Fetch All LRs</h3>
                    <p>Fetch waybill API facilitates to fetch all lrs which are manifested from your panel.</p>
                   
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/order/</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for fetch waybill</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key"
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "shipment": [
            {
                "lrnum": "202106048",
                "order_id": "order12",
                "master_waybill": "3056378238",
                "customer": "customer name, address details,134003",
                "pickup_point": "warehouse name",
                "status": "Manifested",
                "invoice": "inv1",
                "box": 2,
                "manifested_at": "DELHI LARGE",
                "date": "2021-09-08 13:32:23"
            },
            {
                "lrnum": "200924075",
                "order_id": "ORD158",
                "master_waybill": "2545012003466",
                "customer": "kavita sharma, office no - 480, Express tower,303011",
                "pickup_point": "Truxkavi",
                "status": "RTO",
                "invoice": "INV154",
                "box": 1,
                "manifested_at": "JAIPUR LARGE",
                "date": "2020-08-26 02:17:03"
            }
        ]
    }
}</pre>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>  
            </div>  
        </div>  
    </div> 