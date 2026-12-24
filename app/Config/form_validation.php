<?php
$config = [
    'register_rules' => [
                             [
                                 'field' => 'first',
                                 'rules' => 'trim|required',
                                 'errors' => array('required' => 'First Name is empty.')
                             ],
                             [
                                 'field' => 'last',
                                  'rules' => 'trim|required',
                                 'errors' => array('required' => 'Last Name is empty.')
                             ],
                             [
                                 'field' => 'phone',
                                 'label' => 'Contact No.',
                                 'rules' => 'trim|required|min_length[10]|max_length[10]|is_unique[registration.phone]',
                                 'errors' => array(
                                              'required' => 'You must provide a %s.',
                                              'is_unique'     => 'This %s already exists.'
                                             )
                             ],
                             [
                                 'field' => 'email',
                                 'label' => 'Email Id',
                                  'rules' => 'trim|required|valid_email|is_unique[registration.email]',
                                  'errors' => array(
                                            'required' => 'You must provide a %s.',
                                            'is_unique'     => 'This %s already exists.'
                                             )
                             ],
                             [
                                 'field' => 'company',
                                  'rules' => 'trim|required|min_length[6]|xss_clean|is_unique[registration.company]',
                                 'errors' => array('required' => 'Company Name is empty.', 'is_unique'     => 'This %s already exists.')
                             ],
                             
                             [
                                 'field' => 'terms',
                                 'label' => '',
                                  'rules' => 'trim|required',
                                  'errors' => array(
                                            'required' => 'Accept Terms & Conditions.'
                                             )
                             ]
                           ], 
                        'member_rules' => [
                             [
                                 'field' => 'first',
                                 'rules' => 'trim|required',
                                 'errors' => array('required' => 'Please Enter First Name ')
                             ],
                             [
                                 'field' => 'last',
                                  'rules' => 'trim|required',
                                 'errors' => array('required' => 'Please Enter Last Name')
                             ],
                             [
                                 'field' => 'phone',
                                 'label' => 'Contact No.',
                                 'rules' => 'trim|required|min_length[10]|max_length[10]|is_unique[registration.phone]',
                                 'errors' => array(
                                              'required' => 'Please Enter  %s.',
                                              'is_unique'     => 'This %s already exists.'
                                             )
                             ],
                             [
                                 'field' => 'email',
                                 'label' => 'Email Id',
                                  'rules' => 'trim|required|valid_email|is_unique[registration.email]',
                                  'errors' => array(
                                            'required' => 'Please Enter  %s',
                                            'is_unique'     => 'This %s already exists.'
                                             )
                             ],
                             [
                                 'field' => 'company',
                                  'rules' => 'trim|required|min_length[6]|xss_clean|is_unique[registration.company]',
                                 'errors' => array('required' => 'Please Enter Company Name.', 'is_unique'     => 'This %s already exists.')
                             ],                             
                             [
                                 'field' => 'address',
                                 'label' => 'Address',
                                  'rules' => 'trim|required',
                                  'errors' => array( 'required' => 'Please Enter Address' )
                             ],
                             [
                                 'field' => 'city',
                                 'label' => 'City',
                                  'rules' => 'trim|required',
                                  'errors' => array( 'required' => 'Please Enter City' )
                             ],
                             [
                                 'field' => 'state',
                                 'label' => 'State',
                                  'rules' => 'trim|required',
                                  'errors' => array( 'required' => 'Please Enter State' )
                             ],
                              [
                                 'field' => 'pincode',
                                 'label' => 'Pincode',
                                  'rules' => 'trim|required',
                                  'errors' => array( 'required' => 'Please Enter Pincode' )
                             ]
        
                           ], 
    'login_rules' => [
                              
                             [
                                 'field' => 'username',
                                 'label' => 'Username',
                                  'rules' => 'trim|required',
                                  'errors' => array('required' => 'You must provide a %s.')
                             ],
                             
                              [
                                 'field' => 'password',
                                 'label' => 'Password',
                                 'rules' => 'trim|required',
                                  'errors' => array('required' => 'Password is empty.')
                             ]                              
                           ], 
    
    'user_pass' => [
                     [
                      'field'   => 'pass', 
                      'label'   => 'Current Password', 
                      'rules'   => 'required|trim|min_length[6]',
                      'errors' => array('required' => 'Current Password is empty.')   
                      ],
                      [
                      'field'   => 'password', 
                      'label'   => 'Password', 
                      'rules'   => 'required|trim|min_length[6]|matches[cpass]',
                      'errors' => array('required' => 'Password is empty.',
                                       'matches'=>'Password is not match with Confirm Password.')   
                      ],
	              [ 
                       'field'   => 'cpass', 
                       'label'   => 'Confirm Password', 
                       'rules'   => 'required',
                       'errors' => array('required' => 'Confirm Password is empty.')  
                     ]
                           ],
    'cod_pin' => [
                     [
                      'field'   => 'pin', 
                      'label'   => 'New Pin', 
                      'rules'   => 'required|trim|max_length[6]',
                      'errors' => array('required' => 'New Pin is empty.')   
                      ],
                      [ 
                       'field'   => 'cpin', 
                       'label'   => 'Confirm Pin', 
                       'rules'   => 'required',
                       'errors' => array('required' => 'Confirm Pin is empty.')  
                     ]
                ],                       
                           
    'pass_rules' => [
                      [
                     'field'   => 'password', 
                     'label'   => 'Password', 
                     'rules'   => 'required|trim|min_length[6]|matches[cpassword]'
                  ],
			 [ 
                 'field'   => 'cpassword', 
                 'label'   => 'Confirm Password', 
                 'rules'   => 'required'
              ]
                           ],
    'admin_login' => [
                             [
                                 'field' => 'username',
                                 'label' => 'Username',
                                 'rules' => 'required'
                             ],
                             [
                                 'field' => 'password',
                                 'label' => 'Password',
                                 'rules' => 'required'
                             ]
                           ],
    'code_rules' => [ 
                             [
                                 'field' => 'code',
                                 'label' => 'Payment Code',
                                  'rules' => 'trim|required|is_unique[payment_code.code]',
                                  'errors' => array(
                                            'required' => 'You must provide a %s.',
                                            'is_unique'     => 'This %s already exists.'
                                             )
                             ]
        
                           ]
    
];

